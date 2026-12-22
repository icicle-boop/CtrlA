<?php 

include(conn.php);
include('session.php');

$checkboxStatus = $_POST['shipped'];

$orderRows = mysqli_query($connection, "SELECT * FROM orders")->fetch_assoc();

if(isset($_POST['shipped'])) {

}

?>