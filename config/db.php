<?php
$conn = new mysqli("localhost","root","","rasa_nusantara");
if($conn->connect_error){ die("Koneksi gagal"); }
session_start();
?>