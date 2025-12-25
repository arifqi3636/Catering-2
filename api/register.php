<?php
include '../config/db.php';
$name = $_POST['name'];
$email = $_POST['email'];
$pass = md5($_POST['password']);


$conn->query("INSERT INTO users VALUES(NULL,'$name','$email','$pass','user',NOW())");
header("Location: ../login.html");
?>