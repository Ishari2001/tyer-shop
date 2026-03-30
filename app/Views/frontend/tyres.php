<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tyres</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins', sans-serif;
    background:#f8fafc;
    margin:0;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    padding:15px 40px;
    background:#0f172a;
    color:#fff;
}

.navbar a{
    color:#cbd5e1;
    margin-left:20px;
    text-decoration:none;
}

/* SECTION */
.section{
    padding:50px 40px;
}

.section h2{
    margin-bottom:30px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    text-align:center;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.price{
    color:#2563eb;
    font-weight:600;
    margin:10px 0;
}

.btn{
    background:#f59e0b;
    padding:10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

</style>
</head>

<body>

<div class="navbar">
    <div>🚗 TyrePro</div>
    <div>
        <a href="/">Home</a>
        <a href="/services">Services</a>
    </div>
</div>

<div class="section">
    <h2>Available Tyres</h2>

    <div class="grid">

        <div class="card">
            <h3>MRF Tyre</h3>
            <p>Size: 205/55</p>
            <p class="price">Rs.12000</p>
            <button class="btn">Buy Now</button>
        </div>

        <div class="card">
            <h3>CEAT Tyre</h3>
            <p>Size: 195/60</p>
            <p class="price">Rs.9800</p>
            <button class="btn">Buy Now</button>
        </div>

        <div class="card">
            <h3>Michelin Tyre</h3>
            <p>Size: 215/60</p>
            <p class="price">Rs.15000</p>
            <button class="btn">Buy Now</button>
        </div>

    </div>
</div>

</body>
</html>