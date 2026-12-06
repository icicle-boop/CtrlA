<?php
include('conn.php');

if (isset($_POST['add'])) {
        $f_name   = $_POST['f_name'];
        $l_name   = $_POST['l_name'];
        $email    = $_POST['email'];
        $phone    = $_POST['phone'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $checkEmail = "SELECT * from user_account where email = '$email'";
        $result = mysqli_query($connection, $checkEmail);
        $count = mysqli_num_rows($result);

        if ($count > 0) echo "This email is already taken.";
        else {
            mysqli_query($connection, "INSERT INTO `user_account` (`f_name`, `l_name`, `email`, `phone`, `password_hash`, `create_date`) VALUES ('$f_name', '$l_name', '$email', '$phone', '$password', NOW())");
            header("Location: index.html");        
        }
    
        exit;
    }
?>