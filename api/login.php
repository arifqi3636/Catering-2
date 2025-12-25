<?php
include '../config/db.php';
$email = $_POST['email'];
$pass = md5($_POST['password']);


$q = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
$data = $q->fetch_assoc();


if($q->num_rows > 0){
$_SESSION['user'] = $data;
header("Location: ../menu.html");
}else{
echo "Login gagal";
}
?>