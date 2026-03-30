<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - TyrePro</title>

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

/* ===== NAVBAR ===== */
.navbar{
    display:flex;
    justify-content:space-between;
    padding:15px 40px;
    background:#0f172a;
    color:#fff;
}

.logo{
    font-size:22px;
    color:#f59e0b;
    font-weight:600;
}

.nav-links a{
    color:#cbd5e1;
    margin-left:20px;
    text-decoration:none;
}

/* ===== SECTION ===== */
.section{
    padding:60px 40px;
}

/* TITLE */
.section h2{
    text-align:center;
    margin-bottom:40px;
    font-size:28px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
}

/* CARD */
.card{
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

/* FORM */
.form-group{
    margin-bottom:15px;
}

input, textarea{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    outline:none;
}

textarea{
    resize:none;
    height:120px;
}

/* BUTTON */
.btn{
    background:#f59e0b;
    border:none;
    padding:12px;
    width:100%;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

/* CONTACT INFO */
.info p{
    margin-bottom:10px;
    color:#475569;
}

/* MAP */
.map{
    margin-top:30px;
    border-radius:12px;
    overflow:hidden;
}

/* FOOTER */
.footer{
    background:#0f172a;
    color:#cbd5e1;
    text-align:center;
    padding:20px;
    margin-top:40px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .grid{
        grid-template-columns:1fr;
    }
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

<!-- CONTACT SECTION -->
<div class="section">

    <h2>📞 Contact Us</h2>

    <div class="grid">

        <!-- FORM -->
        <div class="card">
            <h3>Send Message</h3>

            <div class="form-group">
                <input type="text" placeholder="Your Name">
            </div>

            <div class="form-group">
                <input type="email" placeholder="Your Email">
            </div>

            <div class="form-group">
                <textarea placeholder="Your Message"></textarea>
            </div>

            <button class="btn">Send Message</button>
        </div>

        <!-- INFO -->
        <div class="card info">
            <h3>Shop Information</h3>

            <p>📍 Location: Your City, Sri Lanka</p>
            <p>📞 Phone: +94 77 123 4567</p>
            <p>📧 Email: info@tyrepro.com</p>
            <p>⏰ Open: 8:00 AM - 8:00 PM</p>

            <!-- MAP -->
            <div class="map">
                <iframe 
                    src="https://maps.google.com/maps?q=colombo&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="200" style="border:0;">
                </iframe>
            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 TyrePro. All rights reserved.</p>
</div>

</body>
</html>