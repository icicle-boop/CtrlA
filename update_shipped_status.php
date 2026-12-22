<?php 

include('conn.php');
include('session.php');

$orderId = $_POST['shipped'];

$orderRows = mysqli_query($connection, "SELECT * FROM orders")->fetch_assoc();

if(isset($orderId)) {
    mysqli_query($connection, "UPDATE `orders` SET `is_shipped?` = 1 WHERE `order_id` = '$orderId';");
    header("Location: merchant-dashboard.php");
    exit;
}else if(!isset($orderId)){
    mysqli_query($connection, "UPDATE `orders` SET `is_shipped?` = 0 WHERE `order_id` = '$orderId';");
    header("Location: merchant-dashboard.php");
}

?>