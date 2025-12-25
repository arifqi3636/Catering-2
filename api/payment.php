<?php
include '../config/db.php';
$id=$_GET['id'];
$conn->query("UPDATE orders SET status='LUNAS' WHERE id='$id'");
header("Location: ../orders.html");
?>