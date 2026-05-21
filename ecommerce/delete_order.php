<?php

include 'connection.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM orders WHERE order_id=$id
");

header("Location: orders.php");

?>