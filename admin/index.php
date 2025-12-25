<?php
include '../config/db.php';
if(!isset($_SESSION['admin'])) header('Location: login.php');
?>
<h2>Dashboard Admin</h2>
<ul>
<li><a href="menu.php">Kelola Menu</a></li>
<li><a href="orders.php">Pesanan</a></li>
<li><a href="chat.php">Chat User</a></li>
</ul>