<?php include '../config/db.php'; if(!isset($_SESSION['admin'])) die('Akses ditolak'); ?>
<h3>Chat User</h3>
<div id="chatBox"></div>
<script>
setInterval(()=>{
fetch('../chat/load.php').then(r=>r.text()).then(d=>chatBox.innerHTML=d);
},2000);
</script>