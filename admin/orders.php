<?php include '../config/db.php'; ?>
<h3>Pesanan Masuk</h3>
<?php
$res=$conn->query("SELECT * FROM orders");
while($o=$res->fetch_assoc()){
echo "Order #$o[id] | Status: $o[status] ";
echo "<a href='?done=$o[id]'>Selesai</a><br>";
}
if(isset($_GET['done'])){
$conn->query("UPDATE orders SET status='SELESAI' WHERE id='$_GET[done]'");
header('Location: orders.php');
}
?>