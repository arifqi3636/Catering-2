<?php
include '../config/db.php';
if(isset($_POST['login'])){
$email=$_POST['email'];
$pass=md5($_POST['password']);
$q=$conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass' AND role='admin'");
if($q->num_rows>0){
$_SESSION['admin']=$q->fetch_assoc();
header('Location: index.php');
}else{ echo 'Login admin gagal'; }
}
?>
<form method="POST">
<input name="email" placeholder="Admin Email"><br>
<input type="password" name="password" placeholder="Password"><br>
<button name="login">Login Admin</button>
</form>