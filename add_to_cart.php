<?php

session_start();
include('conn.php');
include('PHP/pages.php');
include('JS/pages.js');

if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }

$uid = (int) $_SESSION['user_id'];


if (isset($_POST['add'])) {
        $case_id = (string) $_POST['add'];
        $theme = $_POST['theme'];
        $profile = $_POST['profile'];   
        $switch = $_POST['switch'];
        $quantity = (int) $_POST['quantity'];

        $check_keycap_id = "select * from keycaps where theme = '$theme' && profile = '$profile';";
        $check_case_id = "select * from cases where case_id = '$case_id';";
        $check_switch_id = "select * from switch_type where switch_name = '$switch';";

        $result = mysqli_query($connection, $check_keycap_id) -> fetch_assoc();
        $result_case = mysqli_query($connection, $check_case_id) -> fetch_assoc();
        $result_switch = mysqli_query($connection, $check_switch_id) -> fetch_assoc();
        $keycap_id = $result['keycaps_id'];
        $case_price = $result_case['price'];
        $switch_price = $result_switch['price'];

        $amount = ($result['price'] + $case_price + $switch_price) * $quantity;

        $SQL = "insert into `cart_items` (`user_id`, `case_id`, `keycaps_id`, `switch_type`, `quantity`, `order_date`, `total_amount`) values ('$uid', '$case_id', '$keycap_id', '$switch', '$quantity', NOW(), '$amount');";

        if (mysqli_query($connection, $SQL)) {
            //echo 'Item succesfully added to cart!';
            header("Location: index.php");
            $_SESSION['success_message'] = 'Item added to cart!';
            exit;
        }
    }

if (isset($_POST['order'])) {
        $case_id = (string) $_POST['order'];
        $theme = $_POST['theme'];
        $profile = $_POST['profile'];   
        $switch = $_POST['switch'];
        $quantity = (int) $_POST['quantity'];

        $check_keycap_id = "select * from keycaps where theme = '$theme' && profile = '$profile';";
        $check_case_id = "select * from cases where case_id = '$case_id';";
        $check_switch_id = "select * from switch_type where switch_name = '$switch';";

        $result = mysqli_query($connection, $check_keycap_id) -> fetch_assoc();
        $result_case = mysqli_query($connection, $check_case_id) -> fetch_assoc();
        $result_switch = mysqli_query($connection, $check_switch_id) -> fetch_assoc();
        $keycap_id = $result['keycaps_id'];
        $case_price = $result_case['price'];
        $switch_price = $result_switch['price'];

        $amount = ($result['price'] + $case_price + $switch_price) * $quantity;

        $SQL = "insert into `cart_items` (`user_id`, `case_id`, `keycaps_id`, `switch_type`, `quantity`, `order_date`, `total_amount`) values ('$uid', '$case_id', '$keycap_id', '$switch', '$quantity', NOW(), '$amount');";

        mysqli_query($connection, $SQL);
        header("Location: cart.php");
    }
?>