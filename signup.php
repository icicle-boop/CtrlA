<?php

session_start();
require_once 'conn.php';

if (isset($_POST['add'])) {
        $f_name   = $_POST['f_name'];
        $l_name   = $_POST['l_name'];
        $email    = $_POST['email'];
        $phone    = $_POST['phone'];
        $password = password_hash($_POST['password_reg'], PASSWORD_DEFAULT);

        $_SESSION['saved_inputs'] = compact('f_name', 'l_name', 'email', 'phone');
        
        $checkEmail = "SELECT * from user_account where email = '$email'";
        $result = $connection->query($checkEmail);
        $count = mysqli_num_rows($result);

        if ($count > 0) {
            $_SESSION['register_error'] = 'Email is already registered!';
            header("Location: sign-up.php");
            exit;
        }
        else {
            $insert = mysqli_query($connection,"INSERT INTO `user_account` (`f_name`, `l_name`, `email`, `phone`, `password_hash`, `create_date`) VALUES ('$f_name', '$l_name', '$email', '$phone', '$password', NOW())");
        
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            $errors['phone'] = 'Enter a valid number.';
        }

        if ($insert) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $connection->insert_id;
            $_SESSION['name']    = $_POST['f_name'];
            $_SESSION['email']   = $_POST['email'];
            unset($_SESSION['register_error'], $_SESSION['active_form']);
        }

        header("Location: user_profile.php");
        exit;
    }
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];       
    $password = (string) $_POST['password'];

    $sql = "SELECT * FROM user_account WHERE email = '$email'";

    $result = $connection->query($sql);
    if($result->num_rows>0) {
        $user = $result->fetch_assoc();
        $hash = (string) $user['password_hash'];
        if(password_verify($password, $hash)) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['f_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['admin']   = (int) $user['admin'];
            unset($_SESSION['login_error'], $_SESSION['active_form']);

            if ($user['admin']) {
                header("Location: merchant-dashboard.php");
                exit;
            } else {
                header("Location: user_profile.php");
                exit;
            }
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    
    header("Location: index.php");
    exit;
}

/* $errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}*/


?>