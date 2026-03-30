<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services</title>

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
    text-align:center;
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
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.price{
    margin-top:10px;
    color:#16a34a;
    font-weight:600;
}

.btn{
    margin-top:15px;
    background:#3b82f6;
    color:#fff;
    padding:10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="navbar">
    <div>🚗 TyrePro</div>
    <div>
        <a href="/">Home</a>
        <a href="/tyres">Tyres</a>
    </div>
</div>

<div class="section">
    <h2>Our Services</h2>

    <div class="grid">

        <div class="card">
            <h3>Wheel Alignment</h3>
            <p>Professional alignment service</p>
            <div class="price">Rs.2500</div>
            <button class="btn">Book Now</button>
        </div>

        <div class="card">
            <h3>Tyre Patch</h3>
            <p>Quick puncture repair</p>
            <div class="price">Rs.500</div>
            <button class="btn">Book Now</button>
        </div>

        <div class="card">
            <h3>Wheel Balancing</h3>
            <p>Smooth driving experience</p>
            <div class="price">Rs.1500</div>
            <button class="btn">Book Now</button>
        </div>

    </div>
</div>

</body>
</html>