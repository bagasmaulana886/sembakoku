<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Toko · SembakoKu</title>
<link rel="icon" type="image/svg+xml" href="/sembakoku-icon.svg">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;color:#2d2427;background:#e8e3de;font:14px/1.6 'Plus Jakarta Sans',sans-serif}
aside{background:#281e23;color:white;position:fixed;inset:0 auto 0 0;width:224px;padding:32px 18px}
a{color:inherit;text-decoration:none}
strong{font-size:23px;letter-spacing:-1px}
strong span{color:#d7ab93}
nav{display:grid;margin-top:38px;gap:7px}
nav a{padding:13px;border-radius:10px;color:#d8cbc7;font-weight:600}
nav a.active,nav a:hover{background:#633746;color:white}
main{max-width:1450px;margin-left:224px;padding:32px 4%}
.row{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
h1,h2,p{margin:0}h1{letter-spacing:-1px}h2{font-size:18px;margin-bottom:14px}
p,small{color:#6c5b59}
header{margin:25px 0}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-bottom:18px}
.split{grid-template-columns:1.3fr 1fr}
article,details{background:#f9f6f1;padding:22px;border-radius:17px;border:1px solid #d4c9c2;box-shadow:0 5px 16px #29151808}
.big{font-size:clamp(20px,2vw,30px);display:block;margin:6px 0;letter-spacing:-1px}
button,.btn,input{font:inherit;font-weight:700;border:1px solid #c9bdb7;border-radius:10px;padding:10px 15px;background:#f9f6f1;color:#74354a}
button,.btn{cursor:pointer}button:hover,.btn:hover{border-color:#8b4c5c}
.primary{background:#73344a;color:white;border-color:transparent}
button:disabled{opacity:.5;cursor:default}
input{width:100%;margin:6px 0 12px;color:inherit}
.line{border-top:1px solid #ddd3ca;padding:14px 0}
.highlight{background:#552d3c;color:white}.highlight p,.highlight small{color:#ead6ce}
details{margin:12px 0}summary{cursor:pointer;font-weight:700}
small{display:block}
.warn{color:#854a14}
@media(max-width:920px){
aside{position:static;width:100%;padding:16px}nav{display:flex;overflow:auto;margin:10px 0 0}nav a{white-space:nowrap;padding:9px}
main{margin:0;padding:18px}.grid{grid-template-columns:1fr;gap:12px}article{padding:15px}
}
@media print{aside,button,.btn,main>.row{display:none}main{margin:0}}
</style>
<aside><div style="display:flex;align-items:center;gap:10px"><img src="/sembakoku.svg" alt="" width="36" height="36" style="flex:none"><strong>Sembako<span>Ku</span></strong></div><nav></nav></aside>
<main><div class="row"><p>Demo Toko Siak · Simulasi di tab ini</p><a href="/login" class="btn">Masuk</a></div>
<div id="screen"></div><p>Data contoh terpisah dari toko asli. <button id="reset">Atur ulang demo</button></p></main>
<script>
const names=["Beras Pandan Wangi 5 kg","Minyak goreng 1 L","Gula pasir 1 kg","Telur ayam 1 kg","Kopi bubuk 100 g","Tepung terigu 1 kg"];
const prices=[78000,18500,17000,29000,12500,13000];
const pages={home:"Dashboard",pos:"Kasir",stock:"Inventaris",sales:"Penjualan"};
const key="sembakoku-demo-v1";
const initial=()=>({stock:[12,4,16,3,20,8],cart:names.map(()=>0),sales:[
 {items:[1,2,0,0,0,0],cash:120000},{items:[0,0,1,1,0,1],cash:60000}
]});
let state=JSON.parse(sessionStorage.getItem(key))||initial();
const screenEl=document.getElementById("screen");
const money=n=>"Rp"+n.toLocaleString("id-ID");
const total=items=>items.reduce((sum,qty,i)=>sum+prices[i]*qty,0);
const line=(left,right)=>`<div class="line row"><div>${left}</div><b>${right}</b></div>`;
function products(ids,stockMode=false){
 return ids.map(i=>line(`<b>${names[i]}</b><small class="${state.stock[i]<5?"warn":""}">${money(prices[i])} · Stok ${state.stock[i]}</small>`,
 stockMode?`<button data-restock="${i}">+ 1 stok</button>`:`<button data-add="${i}" ${state.cart[i]>=state.stock[i]?"disabled":""}>+ Tambah</button>`)).join("")||"<p>Tidak ada produk.</p>"
}
function home(){
 const low=names.map((_,i)=>i).filter(i=>state.stock[i]<5);
 const revenue=state.sales.reduce((s,r)=>s+total(r.items),0);
 return `<div class="grid">
 <article class="highlight"><p>Omzet penjualan</p><b class="big">${money(revenue)}</b><small>${state.sales.length} transaksi</small></article>
 <article><p>Persediaan</p><b class="big">${state.stock.reduce((s,n)=>s+n,0)} unit</b><small>${names.length} jenis produk</small></article>
 <article><p>Stok menipis</p><b class="big">${low.length} produk</b><a href="#stock">Kelola inventaris →</a></article></div>
 <div class="grid split"><article><h2>Transaksi terbaru</h2>${state.sales.slice(0,5).map((r,i)=>line("Struk #"+(state.sales.length-i),money(total(r.items)))).join("")}<a href="#sales">Lihat struk →</a></article>
 <article><h2>Perlu restok</h2>${products(low,true)}</article></div>`
}
function basket(){
 const bill=total(state.cart);
 return `<article><h2>Keranjang</h2>${state.cart.map((q,i)=>q?line(names[i]+" × "+q,`<button data-minus="${i}">− 1</button>`):"").join("")||"<p>Pilih produk untuk memulai.</p>"}
 <b class="big">${money(bill)}</b><form id="payment"><label>Uang tunai (Rp)<input name="cash" type="number" min="${bill}" max="999999999" required value="${bill}"></label><button class="primary" ${bill?"":"disabled"}>Bayar & buat struk</button></form></article>`
}
function receipts(){
 return state.sales.map(({items,cash},i)=>`<details ${i===0?"open":""}><summary>Struk #${state.sales.length-i} · ${money(total(items))}</summary>${items.map((q,j)=>q?line(names[j]+" × "+q,money(q*prices[j])):"").join("")}${line("Tunai",money(cash))}${line("Kembalian",money(cash-total(items)))}<button onclick="print()">Cetak</button></details>`).join("")
}
function render(){
 const hash=location.hash.slice(1);
 const page=Object.hasOwn(pages,hash)?hash:"home";
 document.querySelector("nav").innerHTML=Object.entries(pages).map(([id,title])=>`<a href="#${id}" class="${id===page?"active":""}">${title}</a>`).join("");
 let content="";
 if(page==="home")content=home();
 else if(page==="sales")content=receipts();
 else content=`<div class="grid ${page==="pos"?"split":""}" ${page==="stock"?'style="grid-template-columns:1fr"':""}><article><input id="search" aria-label="Cari produk" placeholder="Cari produk"><div id="products"></div></article>${page==="pos"?basket():""}</div>`;
 screenEl.innerHTML=`<header class="row"><h1>${page==="home"?"Dashboard Toko":pages[page]}</h1>${page==="pos"?"":'<a href="#pos" class="btn primary">Buka Kasir (POS)</a>'}</header>${content}`;
 const search=document.getElementById("search");
 if(search){
  search.oninput=()=>document.getElementById("products").innerHTML=products(names.map((_,i)=>i).filter(i=>names[i].toLowerCase().includes(search.value.toLowerCase())),page==="stock");
  search.oninput();
 }
}
function save(){
 sessionStorage.setItem(key,JSON.stringify(state));
 render();
}
screenEl.onclick=e=>{
 const {add,minus,restock}=e.target.dataset;
 if(add!==undefined&&state.cart[add]<state.stock[add])state.cart[add]++;
 else if(minus!==undefined&&state.cart[minus]>0)state.cart[minus]--;
 else if(restock!==undefined)state.stock[restock]++;
 else return;
 save();
};
screenEl.onsubmit=e=>{
 e.preventDefault();
 const cash=Number(e.target.elements.cash.value);
 if(!total(state.cart)||cash<total(state.cart))return;
 state.sales.unshift({items:state.cart.slice(),cash});
 state.stock=state.stock.map((qty,i)=>qty-state.cart[i]);
 state.cart.fill(0);
 save();
 location.hash="sales";
};
document.getElementById("reset").onclick=()=>{state=initial();save();location.hash="home"};
window.onhashchange=()=>{render();window.scrollTo(0,0)};
render();
</script>
</html>