<?php
include '../config/db.php';
$res=$conn->query("SELECT * FROM chats ORDER BY id DESC LIMIT 20");
while($c=$res->fetch_assoc()){
echo "<p><b>$c[sender]</b>: $c[message]</p>";
}
?>