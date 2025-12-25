<?php
include '../config/db.php';
$msg=$_POST['msg'];
$user=$_SESSION['user']['id'];
$conn->query("INSERT INTO chats VALUES(NULL,'$user','$msg','user',NOW())");
?>