function loadCart(){
let cart=JSON.parse(localStorage.getItem('cart'))||[];
let list=document.getElementById('cartList');
let total=0;
cart.forEach(c=>{
total+=c.price;
list.innerHTML+=`<li class="list-group-item">${c.name} - Rp ${c.price}</li>`;
});
list.innerHTML+=`<li class="list-group-item active">Total: Rp ${total}</li>`;
}