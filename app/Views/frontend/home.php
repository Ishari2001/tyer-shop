<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TyrePro</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f1f5f9;
}

/* ===== NAVBAR (GLASS STYLE) ===== */
.navbar{
    position:fixed;
    width:100%;
    top:0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:rgba(15,23,42,0.7);
    backdrop-filter:blur(10px);
    color:#fff;
    z-index:1000;
}

.logo{
    font-size:22px;
    font-weight:600;
    color:#f59e0b;
}

.nav-links a{
    color:#cbd5e1;
    margin-left:25px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
    position:relative;
}

/* underline animation */
.nav-links a::after{
    content:'';
    position:absolute;
    width:0;
    height:2px;
    bottom:-5px;
    left:0;
    background:#f59e0b;
    transition:0.3s;
}

.nav-links a:hover::after{
    width:100%;
}

.nav-links a:hover{
    color:#fff;
}

/* ===== HERO ===== */
.hero{
    height:100vh;
    background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.7)),
    url('https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2') center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#fff;
    padding-top:60px;
}

.hero h1{
    font-size:48px;
    margin-bottom:15px;
}

.hero p{
    font-size:18px;
    margin-bottom:25px;
    color:#e2e8f0;
}

/* BUTTON */
.btn{
    background:linear-gradient(135deg,#f59e0b,#f97316);
    padding:14px 28px;
    border:none;
    border-radius:10px;
    color:#000;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(249,115,22,0.3);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(249,115,22,0.4);
}

/* ===== SECTION ===== */
.section{
    padding:80px 50px;
    text-align:center;
}

.section h2{
    font-size:28px;
    margin-bottom:40px;
    color:#0f172a;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* hover animation */
.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
}

/* icon style */
.card h3{
    margin-bottom:10px;
    color:#0f172a;
}

.card p{
    color:#64748b;
}

/* PRICE */
.price{
    margin-top:10px;
    font-weight:600;
    color:#f97316;
}

/* ===== FOOTER ===== */
.footer{
    background:#0f172a;
    color:#cbd5e1;
    text-align:center;
    padding:25px;
    margin-top:40px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🚗 TyrePro</div>
    <div class="nav-links">
        <a href="<?= base_url('/') ?>">Home</a>
        <a href="<?= base_url('services') ?>">Services</a>
        <a href="<?= base_url('tyres') ?>">Tyres</a>
        <a href="<?= base_url('contact') ?>">Contact</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div>
        <h1>Drive Safe with Premium Tyres</h1>
        <p>Alignment • Balancing • Patching • Tyre Sales</p>
        <button class="btn">🚀 Book Service</button>
    </div>
</div>

<!-- SERVICES -->
<div class="section">
    <h2>🔧 Our Services</h2>

    <div class="grid">
        <div class="card">
            <h3>Wheel Alignment</h3>
            <p>Precision alignment for smooth driving</p>
        </div>

        <div class="card">
            <h3>Tyre Patch</h3>
            <p>Fast and reliable puncture repair</p>
        </div>

        <div class="card">
            <h3>Wheel Balancing</h3>
            <p>Reduce vibration & improve control</p>
        </div>
    </div>
</div>

<!-- PRODUCTS -->
<div class="section">
    <h2>🛞 Available Tyres</h2>

    <div class="grid">
        <div class="card">
            <h3>MRF Tyre</h3>
            <p>High durability tyre</p>
            <div class="price">Rs.12000</div>
        </div>

        <div class="card">
            <h3>CEAT Tyre</h3>
            <p>Affordable & reliable</p>
            <div class="price">Rs.9800</div>
        </div>

        <div class="card">
            <h3>Michelin Tyre</h3>
            <p>Premium performance tyre</p>
            <div class="price">Rs.15000</div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 TyrePro. All rights reserved.</p>
</div>

</body>
</html>