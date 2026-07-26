<?php
@ob_start();
session_start();

// Add this line to include the Mailjet library, assuming you've installed it with Composer
require 'vendor/autoload.php'; 

use \Mailjet\Resources;

if (isset($_GET['data'])) {

    include_once 'includes/dbh.inc.php';

    // --- Decryption logic remains the same ---
    $response = $_GET['data'];
    function decryptData($data)
    {
        $cipher = "aes-256-cbc";
        $iv = hex2bin("4690ed68f7b720fcbe2b820d8307cb67");
        $encryption_key = "31a4135318fb765bb037aa53ee1ed3ed";
        $decryptedText = openssl_decrypt($data, $cipher, $encryption_key, 0, $iv);
        return $decryptedText;
    }
    $decryptedresponse = decryptData($response);
    $arr_response = explode("&", $decryptedresponse);
    $id = substr($arr_response[0], 9);
    $transaction_id = $arr_response[2];
    $status = (int) substr($arr_response[3], 0, 1);

    if ($id == 0) {
        echo '<h2>contact support</h2>';
        echo '<a href="home.html#contact"> CONTACT </a>';
    } else {
        if ($status == 1) {
            // NOTE: Using prepared statements here is highly recommended to prevent SQL injection
            $sql = "SELECT * FROM payment WHERE transaction_id='$transaction_id'";
            $req = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            $row1 = mysqli_fetch_array($req);
            $pay_status = $row1['payment_status'];

            if ($pay_status != "success") {
                // --- Database updates ---
                $query = "UPDATE payment SET payment_status='success' WHERE transaction_id='$transaction_id'";
                $update = mysqli_query($conn, $query) or die(mysqli_error($conn));
                $equery = "SELECT * FROM members WHERE id='$id'";
                $result1 = mysqli_query($conn, $equery) or die(mysqli_error($conn));
                $row = mysqli_fetch_array($result1);
                $email = $row['email'];
                $name = $row['name'];
                $hero = "Payment Successful!";
                $type = explode("_", $transaction_id)[1];
                $srishti_id = "SRiSHTi25" . $id;

                $wsname = null; // Initialize wsname
                
                switch ($type) {
                    case "GEN":
                        $query = "UPDATE members SET genfee='paid' WHERE id='$id'";
                        $update = mysqli_query($conn, $query) or die(mysqli_error($conn));
                        $_SESSION['genfee'] = 'paid';
                        break;
                    
                    case "AIO": $wsname = "AION THE EDGE"; break;
                    case "INT": $wsname = "INTERNET OF THINGS"; break;
                    case "HAN": $wsname = "HANDS ON PLC AND SCADA"; break;
                    case "PRO": $wsname = "PROMPT ENGINEERING"; break;
                    case "NAN": $wsname = "NANOVERSE"; break;
                    case "MAT": $wsname = "MATLAB XPLORE"; break;
                    case "EDI": $wsname = "EDIT SMARTER WITH ADOBE"; break;
                    case "DAT": $wsname = "DATA MASTERY WITH EXCEL"; break;
                    case "COD": $wsname = "CODE THE WEB"; break;

                    
                    default: break; // Removed `echo $type;`
                }

                if (isset($wsname)) {
                    $query = "UPDATE workshops SET `fees`='paid' WHERE email='$email' AND workshop ='$wsname'";
                    $update = mysqli_query($conn, $query) or die(mysqli_error($conn));
                    $sql1 = "UPDATE members SET workshops=concat('$wsname' , ', ' , workshops) WHERE email = '$email'";
                    $result = mysqli_query($conn, $sql1) or die(mysqli_error($conn));
                }

                // =======================================================
                // === SERVER-SIDE EMAIL CONFIRMATION WITH MAILJET ===
                // =======================================================

                // Replace with your actual Mailjet API keys (store these securely, e.g., in environment variables)
                $mj = new \Mailjet\Client('2647708e3931a070332ce5782789ff42', '158eb2a4eb07517b98fe85962ae43c8f', true, ['version' => 'v3.1']);

                // Prepare email content based on payment type
                if ($wsname) {
                    // Workshop confirmation email
                    $subject = "Your SRiSHTi 2k25 Workshop Registration is Confirmed!";
                    $htmlBody = "<h1>Thank You, {$name}!</h1>
                                 <p>Your registration for the workshop <strong>'{$wsname}'</strong> is confirmed.</p>
                                 <p>Your SRiSHTi ID is: <strong>{$srishti_id}</strong>.</p>
                                 <p>We look forward to seeing you there!</p>";
                } else {
                    // General registration confirmation email
                    $subject = "Your SRiSHTi 2k25 Registration is Confirmed!";
                    $htmlBody = "<h1>Payment Successful, {$name}!</h1>
                                 <p>Thank you for registering for SRiSHTi 2k25. Your participation is confirmed.</p>
                                 <p>Your SRiSHTi ID is: <strong>{$srishti_id}</strong>.</p>";
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => "ieeesc12951@psgtech.ac.in", // Use a verified sender email from your Mailjet account
                                'Name' => "SRiSHTi 2k25 Team"
                            ],
                            'To' => [
                                [
                                    'Email' => $email,
                                    'Name' => $name
                                ]
                            ],
                            'Subject' => $subject,
                            'HTMLPart' => $htmlBody
                        ]
                    ]
                ];

                // Send the email
                $response = $mj->post(Resources::$Email, ['body' => $body]);

                // Optional: You can log the result for debugging
                if (!$response->success()) {
                    error_log("Mailjet Error: " . $response->getReasonPhrase());
                }


            } else {
                header("location:./home.html ");
                exit();
            }
        } else {
            $hero = "Payment Failed";
        }
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Payment Status - SRiSHTi 2k25</title>
            <link rel="icon" href="assets/SRiSHTi-logo.png">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
            <style> 
                body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
                .status-card { background-color: #ffffff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07); text-align: center; padding: 40px 30px; max-width: 450px; width: 100%; border-top: 6px solid; transition: all 0.3s ease; box-sizing: border-box; }
                .status-card.success { border-color: #28a745; }
                .status-card.failure { border-color: #dc3545; }
                .icon-wrapper { width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 25px; display: flex; justify-content: center; align-items: center; font-size: 40px; color: #ffffff; }
                .icon-wrapper.success { background-color: #28a745; }
                .icon-wrapper.failure { background-color: #dc3545; }
                h1 { font-size: 26px; font-weight: 700; margin-bottom: 15px; color: #333; }
                p { color: #666; font-size: 16px; line-height: 1.6; margin-bottom: 30px; }
                ul { list-style: none; padding: 0; text-align: left; margin: 0 auto 30px; max-width: 320px; color: #666; }
                ul li { position: relative; padding-left: 25px; margin-bottom: 12px; }
                ul li::before { content: '›'; position: absolute; left: 0; color: #dc3545; font-weight: bold; font-size: 20px; line-height: 1; }
                .btn { display: inline-block; background-color: #007bff; color: #ffffff; padding: 12px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 16px; transition: background-color 0.3s ease, transform 0.2s ease; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2); }
                .btn:hover { background-color: #0056b3; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3); }
                .footer-text { margin-top: 30px; font-size: 14px; color: #888; }
                .footer-text a { color: #007bff; text-decoration: none; font-weight: 600; }
                .footer-text a:hover { text-decoration: underline; }
                @media (max-width: 480px) {
                    .status-card { padding: 30px 20px; }
                    h1 { font-size: 22px; }
                    p { font-size: 15px; }
                    .icon-wrapper { width: 70px; height: 70px; font-size: 34px; }
                }
            </style>
        </head>
        <body>

            <?php if ($status == 1): ?>
                <div class="status-card success">
                    <div class="icon-wrapper success"><span>&#10003;</span></div>
                    <h1><?php echo $hero; ?></h1>
                    <p>
                        <strong>Thank You!</strong> 
                        We are excited to have you with us at SRiSHTi 2k25! A confirmation email has been sent to you.
                    </p>
                    <a href="home.html" class="btn">Back to Home</a>
                    <a href="events.php" class="btn">Back to Events</a>
                    <div class="footer-text">
                        Having trouble? <a href="home.html#contact">Contact Support</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="status-card failure">
                    <div class="icon-wrapper failure"><span>&#10007;</span></div>
                    <h1><?php echo $hero; ?></h1>
                    <p>
                        We're sorry, but we couldn't process your payment. Please try the following steps:
                    </p>
                    <ul>
                        <li>Retry the payment after a few minutes.</li>
                        <li>Clear your browser's cache and try again.</li>
                        <li>Ensure your payment details are correct.</li>
                    </ul>
                    <a href="home.html" class="btn">Try Again</a>
                    <div class="footer-text">
                        If the problem persists, <a href="home.html#contact">please contact us</a> for assistance.
                    </div>
                </div>
            <?php endif; ?>
        
            </body>
        </html>
        <?php
    }
} else {
    header("location:home.html ");
    exit();
}
?>
