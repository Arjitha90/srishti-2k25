<?php

session_start();

if (isset($_SESSION['email'])) {

    $wsname = $_POST['wsname'];
    $email = $_SESSION['email'];

    include_once 'includes/dbh.inc.php';

    $query = "SELECT * FROM workshops WHERE email='$email' and workshop='$wsname' and fees='paid'";
    $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $num_row = mysqli_num_rows($result);
    $row = mysqli_fetch_array($result);

    $count_query = "SELECT * FROM workshops WHERE workshop='$wsname' and fees='paid'";
    $count = mysqli_query($conn, $count_query) or die(mysqli_error($conn));
    $count_rows = mysqli_num_rows($count);
    // $count_ws = mysqli_fetch_assoc($count);

    if ($num_row >= 1) {
        echo 'rem';
    } else {
        if ($count_rows > 69) {
            echo 'full';
            // echo $count;
        } else {
            $selectquery = "SELECT * FROM workshops WHERE email='$email' and workshop ='$wsname'";
            $execute = mysqli_query($conn, $selectquery) or die(mysqli_error($conn));
            $existing_entries = mysqli_num_rows($execute);
            if ($existing_entries == 0) {
                $sql = "INSERT INTO workshops(email, workshop, fees) VALUES ('$email', '$wsname','')";
                $update = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                // $result = mysqli_query($conn, $query) or die(mysqli_error());
                echo 'true';
            } else {
                echo 'true';
            }
        }
    }
} else {
    echo 'false';
}
