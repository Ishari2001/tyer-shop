<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>

/* ===== PAGE BACKGROUND ===== */
.main{
    margin-left:240px;
    padding:30px;
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    min-height:100vh;
}

/* ===== TITLE ===== */
.main h2{
    font-size:28px;
    font-weight:600;
    margin-bottom:25px;
    color:#0f172a;
}

/* ===== GRID ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

/* ===== CARD DESIGN ===== */
.card{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(12px);
    padding:25px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,0.4);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* glow effect */
.card::before{
    content:'';
    position:absolute;
    width:150%;
    height:150%;
    background:linear-gradient(120deg,transparent,#60a5fa,transparent);
    top:-100%;
    left:-100%;
    opacity:0.1;
    transition:0.5s;
}

.card:hover::before{
    top:0;
    left:0;
}

/* hover animation */
.card:hover{
    transform:translateY(-6px) scale(1.02);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* ===== TEXT ===== */
.card h3{
    font-size:14px;
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:700;
    color:#020617;
}

/* ===== COLOR BORDERS ===== */
.card:nth-child(1){
    border-left:6px solid #22c55e;
}

.card:nth-child(2){
    border-left:6px solid #3b82f6;
}

.card:nth-child(3){
    border-left:6px solid #f59e0b;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .main{
        margin-left:200px;
    }
}

</style>

<div class="main">

    <h2>Dashboard Overview</h2>

    <div class="grid">

        <div class="card">
            <h3>Today's Sales</h3>
            <p>Rs. 45,000</p>
        </div>

        <div class="card">
            <h3>Services Completed</h3>
            <p>30 Jobs</p>
        </div>

        <div class="card">
            <h3>Stock Value</h3>
            <p>Rs. 300,000</p>
        </div>

    </div>

</div>

<?= view('layout/footer') ?>