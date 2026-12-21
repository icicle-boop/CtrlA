<?php 

include 'session.php';
include 'conn.php';

$uid = (int) $_SESSION['user_id'];

if(isset($_POST['place_order'])) {
    $updateQuery = "UPDATE cart_items SET order_is_placed = 1 WHERE user_id = '$uid' AND order_is_placed = 0";
    $addToOrders = "INSERT INTO orders (cart_item_id, user_id) SELECT cart_item_id, user_id FROM cart_items WHERE user_id = '$uid' AND order_is_placed = 1 AND cart_item_id NOT IN (SELECT cart_item_id FROM orders)";
    mysqli_query($connection, $updateQuery);
    mysqli_query($connection, $addToOrders); 
    $order = mysqli_query($connection, "SELECT order_id FROM orders WHERE user_id = $uid AND order_id NOT IN (SELECT order_id FROM pays) ORDER BY order_id DESC LIMIT 1");
    $payment = $_POST['payment']; // Default payment method
    if($payment === 'cash on delivery') {
      $status = "pending payment";
    }else{
      $status = "paid";
    }
    //Get amount from database
    $amount = $_POST['amount'];
    $orders = $order->fetch_assoc();
    $orderId = $orders['order_id'];
    $updatePays = "INSERT INTO pays VALUES ($uid, $orderId, '$payment', $amount, '$status', $orderId, NOW())";
    mysqli_query($connection, $updatePays);
    header("Location: user_profile.php");
    exit;
}


?>