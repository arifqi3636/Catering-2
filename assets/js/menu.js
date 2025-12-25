function loadMenu(){
fetch('api/products.php')
.then(r=>r.json())
.then(data=>{
let html='';
data.forEach(p=>{
html+=`<div class="col-md-3"><div class="card mb-3">
<img src="assets/img/${p.image}" class="card-img-top">
<div class="card-body">
<h5>${p.name}</h5>
<p>Rp ${p.price}</p>
<button class="btn btn-success" onclick="addCart(${p.id},'${p.name}',${p.price})">Tambah</button>
</div></div></div>`;
});
document.getElementById('menuList').innerHTML=html;
});
}
function addCart(id,name,price){
let cart=JSON.parse(localStorage.getItem('cart'))||[];
cart.push({id,name,price,qty:1});
localStorage.setItem('cart',JSON.stringify(cart));
alert('Ditambahkan ke keranjang');
}