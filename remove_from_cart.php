<?php

require 'session.php';
require 'conn.php';

$uid = (int) $_SESSION['user_id'];

if(isset($_POST['remove_item'])) {
    $cart_item_id = $_POST['remove_item'];
    $deleteQuery = "DELETE FROM cart_items WHERE cart_item_id = '$cart_item_id' AND user_id = '$uid'";
    mysqli_query($connection, $deleteQuery);
    header("Location: cart.php");
}

?>