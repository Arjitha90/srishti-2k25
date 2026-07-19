<?php

session_start();
include_once 'includes/dbh.inc.php'; 

if(isset($_SESSION['email'])){

    if(isset($_SESSION['genfee']) && $_SESSION['genfee']=='paid'){
        $fsname = $_POST['fsname'];
        $email = $_SESSION['email'];


        $query = "SELECT * FROM `flagship` WHERE email='$email' and flagname = '$fsname'";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        $num_row = mysqli_num_rows($result);
        $row = mysqli_fetch_array($result);

        // if ($num_row = 1) {

//         //     $_SESSION['flagship'] = $row['flagship'];
//         //     $ev_arr = explode (", ", $_SESSION['flagship']); 

            if ($num_row >= 1){
                echo 'rem';
            }else {
                $query = "UPDATE members SET flagship=concat('$fsname' , ', ' , flagship) WHERE email = '$email'" ;
                // $sql = "UPDATE flagship SET `$fsname`='yes' WHERE email = '$email'";
                
                $sql = "INSERT INTO flagship(email, flagname) VALUES ('$email', '$fsname')";

                $update = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
                
                echo 'true';
                // echo "UPDATE members SET flagship='' WHERE email = '$email'" ;
            }

        
//         // else{
//         //     echo 'false';
//         // }
    }else {
        echo 'genfee';
    }
}else{
    echo 'false';
}

?>
