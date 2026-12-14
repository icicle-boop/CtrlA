<?php
session_start();
include('conn.php');

if (isset($_POST['add'])) {
        $f_name   = $_POST['f_name'];
        $l_name   = $_POST['l_name'];
        $email    = $_POST['email'];
        $phone    = $_POST['phone'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $check_email_query = "SELECT email FROM user_account WHERE email='$email'";
        $check_email_query_run = mysqli_query($connection, $check_email_query);
        
        if (mysqli_num_rows($check_email_query_run) > 0) {
                $_SESSION['status'] = "Email already exists";
                header("Location: signup.php");
                exit;
        } else {
                $query = "INSERT INTO `user_account` (`f_name`, `l_name`, `email`, `phone`, `password_hash`, `create_date`) VALUES ('$f_name', '$l_name', '$email', '$phone', '$password', NOW())";
                $query_run = mysqli_query($connection, $query);

                if ($query_run) {
                        header("Location: CtrlA-main.html");
                        exit;
                } else {
                         $_SESSION['status'] = "Registration failed: " . mysqli_error($connection);
                        header("Location: signup.php");
                        exit;
                }
        }
}