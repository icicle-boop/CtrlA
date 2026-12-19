<?php
include('conn.php');
include('PHP/pages.php');
if (isset($_POST['add'])) {
        $case_id = $_POST['add'];
        $theme = $_POST['theme'];
        $profile = $_POST['profile'];   
        $switch = $_POST['switch'];

        $check_keycap_id = "select * from keycaps where theme = '$theme' && profile = '$profile';";
        $result = mysqli_query($connection, $check_keycap_id) -> fetch_assoc();
        $keycap_id = $result['keycaps_id'];


        $SQL = "insert into `contains` (`case_id`, `keycaps_id`, `switch_name`) values ('$case_id', '$keycap_id', '$switch');";

        mysqli_query($connection, $SQL);
        echo 'Item succesfully added to cart!';
        header("Location: index.html");
    }

if (isset($_POST['order'])) {
        $case_id = $_POST['order'];
        $theme = $_POST['theme'];
        $profile = $_POST['profile'];   
        $switch = $_POST['switch'];

        $check_keycap_id = "select * from keycaps where theme = '$theme' && profile = '$profile';";
        $result = mysqli_query($connection, $check_keycap_id) -> fetch_assoc();
        $keycap_id = $result['keycaps_id'];


        $SQL = "insert into `contains` (`case_id`, `keycaps_id`, `switch_name`) values ('$case_id', '$keycap_id', '$switch');";

        mysqli_query($connection, $SQL);
        header("Location: cart.html");
    }
?>