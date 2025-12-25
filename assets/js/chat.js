setInterval(loadChat,2000);
function loadChat(){
fetch('chat/load.php').then(r=>r.text()).then(d=>chatBox.innerHTML=d);
}
function sendChat(){
fetch('chat/send.php',{method:'POST',body:new URLSearchParams({msg:msg.value})});
msg.value='';
}