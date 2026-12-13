<?php
include('conn.php');

if (isset($_POST['add'])) {
        $f_name   = $_POST['f_name'];
        $l_name   = $_POST['l_name'];
        $email    = $_POST['email'];
        $phone    = $_POST['phone'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $check_email_query = "SELECT email FROM user_account WHERE email='$email'";
        $check_email_query_run = mysqli_query($con, $check_email_query);
        
        if (mysql_num_rows($check_email_query_run) > 0) {
                $_SESSION['status'] = "Email already exists";
                header("Location: CtrlA-main.html");
                exit;
        } else {
                $query = "INSERT INTO `user_account` (`f_name`, `l_name`, `email`, `phone`, `password_hash`, `create_date`) VALUES ('$f_name', '$l_name', '$email', '$phone', '$password', NOW())";
                $query_run = mysqli_query($connection, $query);

                if ($query_run) {
                        $_SESSION['status'] = "Registrations Successful";
                        header("Location: CtrlA-main.html");
                        exit;
                } else {
                        $_SESSION['status'] = "Registrations Failed";
                        header("Location: CtrlA-main.html");
                        exit;
                }
        }
}
