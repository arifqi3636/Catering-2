<?php
include '../config/db.php';
$user=$_SESSION['user']['id'];
$total=100000; // simulasi
$conn->query("INSERT INTO orders VALUES(NULL,'$user','$total','MENUNGGU',NOW())");
header("Location: ../orders.html");
?>