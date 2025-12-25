<?php
include '../config/db.php';
if(!isset($_SESSION['user'])) die('Login dulu');
$uid=$_SESSION['user']['id'];
$res=$conn->query("SELECT * FROM orders WHERE user_id='$uid'");
while($o=$res->fetch_assoc()){
echo "<div class='card p-2 mb-2'>Order #$o[id] | Total: Rp$o[total] | Status: $o[status]</div>";
}
?>