<?php
session_start();
include('conn.php');
header('Content-Type: application/json');

$email    = mysqli_real_escape_string($connection, strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$check_email_query = "SELECT f_name, password_hash FROM `user_account` WHERE email ='$email'";
$check_email_query_run = mysqli_query($connection, $check_email_query);

if (mysqli_num_rows($check_email_query_run) > 0) {
    $row = mysqli_fetch_assoc($check_email_query_run);

    if (password_verify($password, $row['password_hash']))
    {
        $_SESSION['email']  = $email;
        $_SESSION['f_name'] = $row['f_name'];
        echo json_encode(['ok' => true, 'message' => 'Logged in!']);
    } else {
        echo json_encode(['ok' => false, 'message' => 'Incorrect password.']);
    }
} else {
    echo json_encode(['ok' => false, 'message' => 'Email not registered. (PHP received: [' . $email . '])']);
}