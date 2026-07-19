<?php
@ob_start();
session_start();
include_once '../includes/dbh.inc.php';


// echo "hello";
$response = array(
    'success' => 0,
    'message' => 'ERROR: submitting the form'
);



// If form is submitted
if (isset($_POST['name']) && isset($_POST['email'])){
    // Get the submitted form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    // $password = $_POST['password'];
    $password = $_POST['createpassword'];
    $confirm_password = $_POST['confirmpassword'];
    $mobile = $_POST['phone'];
    $department = $_POST['depart'];
    $cgname = $_POST['cgname'];
    $accomodation = $_POST['accomodation'] ?? 'No';
    $gender = $_POST['gcheck'];
    


    if (!empty($name) && !empty($email) && !empty($mobile) && !empty($cgname)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $response['message'] = 'Please enter a valid email.';
        }
         elseif (strlen($mobile) != 10) {
            $response['message'] = 'Mobile Number must be 10 digits.';
        }
        elseif($password != $confirm_password)
        {
            $response['message'] = 'Password Mismatch';
        }
        elseif (strlen($cgname) <= 4) {
            $response['message'] = 'Enter your college name (as per ID card).';
        } elseif (strlen($password) <= 8) {
            $response['message'] = 'Password must be at least 8 characters.';
            //VALIDATION
        } elseif (!preg_match("#[0-9]+#", $password)) {
            $response['message'] = "Your Password Must Contain At Least 1 Number!";
        } elseif (!preg_match("#[A-Z]+#", $password)) {
            $response['message'] = "Your Password Must Contain At Least 1 Capital Letter!";
        } elseif (!preg_match("#[a-z]+#", $password)) {
            $response['message'] = "Your Password Must Contain At Least 1 Lowercase Letter!";
        } elseif (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $password)) {
    $response['message'] = "Your Password Must Contain At Least 1 special character!";
    }
    else {


    $result = mysqli_query($conn, "SELECT * FROM members WHERE email = '$email'");
    $num_row = mysqli_num_rows($result);

    if ($num_row < 1) { $spassword=password_hash($password, PASSWORD_BCRYPT, array('cost'=> 12));

        $insert1 = mysqli_query($conn, "INSERT INTO `eusers`(name, email, password, mobile, depart, cgname,
        accomodation,Gender) VALUES ('$name', '$email','$spassword','$mobile','$department','$cgname','$accomodation', '$gender')");
        $insert = mysqli_query($conn, "INSERT INTO `members`(`name`, `email`, `mobile`, `depart`,
        `cgname`,`events`,`workshops`,`paperpres`,`flagship`,`genfee`,`gender`,`accomodation`) VALUES ('$name', '$email',
        '$mobile', '$department', '$cgname','','','','','','$gender','$accomodation')");
        //  $insert1 = mysqli_query($conn, "INSERT INTO `eusers`(name, email, password, mobile, depart, cgname) VALUES ('$name', '$email','$spassword','$mobile','$department','$cgname')");
        //  $insert = mysqli_query($conn, "INSERT INTO `members`(`name`, `email`, `mobile`, `depart`,
        //  `cgname`,`events`,`workshops`,`paperpres`,`flagship`,`genfee`) VALUES ('$name', '$email',
        //  '$mobile', '$department', '$cgname','','','','','')");
 
        if ($insert) {


      //  $_SESSION['login'] = $conn->$insert;
        
      //  $user_id = $conn->insert_id; // Gets the ID of the user just created
      //  $_SESSION['login'] = $user_id; // Stores the ID in the session
        
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['mobile'] = $mobile;
        $_SESSION['depart'] = $department;
        $_SESSION['cgname'] = $cgname;
        $_SESSION['accomodation'] = $accomodation;

        $_SESSION['genfee'] = 'unpaid'; //initial fee status

        
        $response['success'] = 1;
        $response['message'] = 'Registered Successfully';
        // header("location: ../home.php");

        } else {
        $response['message'] = 'Error: please try again';
        // header("Location:home.php");

        }
        } else {
        $response['message'] = 'Email already in system! Try to Login';
        }

        }
        } else {
        $response['message'] = 'Please fill all the mandatory fields.';

        }
        echo $response['message'];
        }else{
        $response['message'] = 'Please check the details you have entered';
        echo $response['message'];
        // echo json_encode($response);
        }


        // echo $name, $email, $create_password, $confirm_password, $mobile, $cgname, $accomodation;
        // Check whether submitted data is not empty

        // Return response