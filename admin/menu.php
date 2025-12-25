<?php include '../config/db.php'; if(!isset($_SESSION['admin'])) die('Akses ditolak'); ?>
<h3>Kelola Menu</h3>
<form method="POST">
<input name="name" placeholder="Nama Menu">
<input name="price" placeholder="Harga">
<input name="image" placeholder="Gambar">
<button name="save">Tambah</button>
</form>


<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO products VALUES(NULL,'$_POST[name]','$_POST[price]','$_POST[image]','')");
}
$res=$conn->query("SELECT * FROM products");
while($p=$res->fetch_assoc()){
echo "$p[name] - Rp$p[price]<br>";
}
?>