<?php
@ob_start();
session_start();



if (isset($_SESSION['email'])) {
    if (isset($_POST['type'])) {

        $email = $_SESSION['email'];
        $type = $_POST['type'];
        // echo  $type;
        // echo $_SESSION['email'];

        include_once '../includes/dbh.inc.php';
        require_once '../includes/secrets.php';

        function encryptData($data)
        {
            $cipher = "aes-256-cbc";
            $encryption_key = SRISHTI_PAY_ENC_KEY;
            $iv = hex2bin(SRISHTI_PAY_ENC_IV_HEX);
            $tag = null;
            $options = 0;
            $encrypted_data = openssl_encrypt($data, $cipher, $encryption_key, $options, $iv);
            return $encrypted_data;
        }

        switch ($type) {
            case "GEN":
                if ($_SESSION['genfee'] == "paid") {
                    echo 'already';
                    exit;
                }
                if ($_SESSION['cgname'] == "PSG College of Technology" || $_SESSION['cgname'] == "PSG Institute of Technology") {
                    $fees = 1;
                } else {
                    $fees = 2;
                }

                break;
            case "AIO":
                $fees = 1; //700
                break;
            case "INT":
                $fees = 650; //650
                break;
            case "HAN":
                $fees = 1; //800
                break;
            case "PRO":
                $fees = 1; //700
                break;
            case "NAN":
                $fees = 1; //700
                break;
            case "MAT":
                $fees = 600; //600
                break;
            case "EDI":
                $fees = 600; //600
                break;
            case "DAT":
                $fees = 1; //600
                break;
            case "COD":
                $fees = 1; //600
                break;
            
            default:
                $fees = 750;
                break;
        }

        $id = $_SESSION['login'];
        if ($id == 0) {
            echo 'false';
        } else {

            $fname = $_SESSION['name'];
            $name = str_replace(" ", "$", $fname);
            $type = $_POST['type'];
            $returnurl = "https://srishti.psgtech.ac.in/payconfirm.php";
          //  $returnurl = "http://localhost/SRISHTI_2k25/payconfirm.php";
            $transactionid = "SRISHTI_" . $type . "_" . $id . substr(md5(microtime()), 0, 6);
            date_default_timezone_set('Asia/Kolkata');
            $date = date('Y/m/d H:i:s', time());

            $query = "INSERT INTO payment (id,name,amount,transaction_id,payment_status,added_on) VALUES ('$id','$fname','$fees','$transactionid','Created','$date')";
            $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

            //$data = "srishtiid=SRISHTI24" . $id . " name=" . $name . " email=" . $email . " categoryid=17 transactionid=" . $transactionid . " fees=" . $fees . " returnurl=" . $returnurl . " provider=1";
            $data = "reg_id=SRISHTI25" . $id . " name=" . $name . " email=" . $email . " category=17 txn_id=" . $transactionid . " amt=" . $fees . " client_returnurl=" . $returnurl . " provider=2";
            $hash = base64_encode(hash('sha256', $data, true));
            $finalstr = $data . $hash;
            $encdata = encryptData($finalstr);
            $url = "https://cms.psgps.edu.in/payapp?payment=" . $encdata;
            //$url = "http://cms.psgps.edu.in/payapp?payment=" . $encdata;
            echo $url;
        }
    } else {
        echo 'false';
    }
} else {
    header("location:../login.php ");
}
