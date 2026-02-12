<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LIST RAFZZ NESIA</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f4f4;display:flex;flex-direction:column;align-items:center;min-height:100vh;padding-bottom:40px;}

header{text-align:center;padding:40px 20px 10px;font-size:36px;font-weight:800;letter-spacing:2px;}
.subtitle{text-align:center;font-size:14px;color:#666;margin-bottom:30px;}

.logo img{width:160px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.15);margin-bottom:30px;display:block;}

.container{display:grid;grid-template-columns:repeat(2,240px);gap:25px;justify-content:center;align-items:start;margin-top:30px;padding-bottom:80px;width:100%;max-width:560px;}

.card{background:white;width:240px;height:240px;padding:20px;text-align:center;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,0.1);transition:.3s;display:flex;flex-direction:column;justify-content:center;align-items:center;}
.card:hover{transform:translateY(-6px);}

.card img{width:60px;margin-bottom:12px;}
.card h2{font-size:18px;margin-bottom:6px;font-weight:700;}
.card p{font-size:13px;color:#666;margin-bottom:15px;max-width:180px;}

.btn{background:black;border:none;padding:11px;width:100%;color:white;font-weight:600;border-radius:8px;cursor:pointer;}
.btn:hover{background:#333;}

/* PAGE ORDER */
.order-page{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:#f4f4f4;
z-index:999;
padding:30px 20px;
overflow-y:auto;
}

.order-wrapper{
max-width:420px;
margin:auto;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.order-page h2{text-align:center;margin-bottom:20px;}

.price-item{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding:10px;border:1px solid #ddd;border-radius:8px;}

.order-actions{
margin-top:25px;
display:flex;
flex-direction:column;
gap:12px;
}

.contact-btn{
background:black;
color:white;
border:none;
padding:14px;
border-radius:10px;
font-weight:600;
cursor:pointer;
font-size:15px;
transition:.3s;
}

.contact-btn:hover{
background:#333;
}

.back-btn{background:#ccc;color:black;}

footer{text-align:center;padding:25px;font-size:13px;color:#555;margin-top:30px;}
</style>
</head>

<body>

<header>LIST RAFZZ NESIA</header>
<div class="subtitle">Premium Digital Market & Hosting Services</div>

<div class="logo">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
</div>

<!-- MAIN PRODUCTS -->
<div class="container" id="productPage">

<div class="card">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
<h2>JASTEB</h2>
<p>Jasa tebas terpercaya dengan proses cepat.</p>
<button class="btn" onclick="openOrder('JASTEB')">ORDER</button>
</div>

<div class="card">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
<h2>UNCHEK</h2>
<p>Layanan uncheck data profesional.</p>
<button class="btn" onclick="openOrder('UNCHEK')">ORDER</button>
</div>

<div class="card">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
<h2>APK JASTEB</h2>
<p>Aplikasi jasteb otomatis stabil.</p>
<button class="btn" onclick="openOrder('APK JASTEB')">ORDER</button>
</div>

<div class="card">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
<h2>TEAMRESS</h2>
<p>Jasa team ress profesional.</p>
<button class="btn" onclick="openOrder('TEAMRESS')">ORDER</button>
</div>



<div class="card">
<img src="https://h.top4top.io/p_36894mbu41.jpg">
<h2>PT JASTEB</h2>
<p>Layanan PT jasteb profesional dan aman.</p>
<button class="btn" onclick="openOrder('PT JASTEB')">ORDER</button>
</div>

</div>

<!-- ORDER PAGE -->
<div class="order-page" id="orderPage">
<div class="order-wrapper">

<div class="checkout-logo" style="text-align:center;margin-bottom:20px;">
<img src="https://h.top4top.io/p_36894mbu41.jpg" style="width:120px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.15);">
</div>
<h2 id="orderTitle">ORDER</h2>

<div id="priceList"></div>

<div class="order-actions">
<button class="contact-btn" onclick="sendWhatsApp()">Order via WhatsApp</button>
<button class="contact-btn" onclick="sendTelegram()">Order via Telegram</button>
</div>
</div>
</div>

<footer>© 2026 RAFZZ NESIA</footer>

<script>
let selectedProduct = '';

const productPrices = {

'JASTEB':[
'5K 100+ RESSULT',
'10K 200+ RESSULT',
'15K 300+ RESSULT',
'20K 400+ RESSULT',
'25K 500+ RESSULT',
'30K 600+ RESSULT',
'35K 700+ RESSULT',
'40K 800+ RESSULT',
'45K 900+ RESSULT',
'50K 1000+ RESSULT'
],

'UNCHEK':[
'10K : 50 UNCHEK',
'20K : 100 UNCHEK',
'30K : 150 UNCHEK',
'40K : 200 UNCHEK',
'50K : 250 UNCHEK'
],

'APK JASTEB':[
'20K/2EMAIL',
'40K/5EMAIL',
'60K/10EMAIL',
'70K/UNLIMITED EMAIL'
],

'TEAMRESS':[
'MEMBER 20K',
'ADMIN 45K'
],

'PT JASTEB':[
'15K/1EMAIL',
'30K/3EMAIL',
'45K/6EMAIL',
'50K/UNLIMITED EMAIL'
]

};

function openOrder(product){
selectedProduct = product;

document.getElementById('productPage').style.display='none';
document.getElementById('orderPage').style.display='block';
document.getElementById('orderTitle').innerText='ORDER '+product;

renderPriceList(product);
}

function renderPriceList(product){
let container = document.getElementById('priceList');
container.innerHTML='';

if(!productPrices[product]){
container.innerHTML='<p>Belum ada price list.</p>';
return;
}

productPrices[product].forEach(price=>{
container.innerHTML += `
<div class="price-item">
<label><input type="radio" name="priceOption" value="${price}"> ${price}</label>
</div>
`;
});
}

function getSelected(){
let selected = document.querySelector('#priceList input[name=priceOption]:checked');
return selected ? selected.value : '';
}

function sendWhatsApp(){
let text = `Halo saya ingin order ${selectedProduct} - ${getSelected()}`;
window.open(`https://wa.me/628XXXXXXXXXX?text=${encodeURIComponent(text)}`);
}

function sendTelegram(){
let text = `Halo saya ingin order ${selectedProduct} - ${getSelected()}`;
window.open(`https://t.me/USERNAME_TELEGRAM?text=${encodeURIComponent(text)}`);
}
</script>

</body>
</html>
