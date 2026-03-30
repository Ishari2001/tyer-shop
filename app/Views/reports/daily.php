<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>

/* ===== MAIN AREA ===== */
.main{
    margin-left:240px;
    padding:30px;
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    min-height:100vh;
}

/* TITLE */
.main h2{
    font-size:28px;
    font-weight:600;
    margin-bottom:20px;
    color:#0f172a;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.85);
    backdrop-filter:blur(10px);
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid rgba(255,255,255,0.4);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* hover effect */
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* TOP LABEL */
.card h3{
    font-size:14px;
    color:#64748b;
    margin-bottom:10px;
}

/* VALUE */
.card p{
    font-size:28px;
    font-weight:700;
    color:#0f172a;
}

/* COLOR ACCENTS */
.card:nth-child(1){
    border-left:6px solid #22c55e;
}

.card:nth-child(2){
    border-left:6px solid #ef4444;
}

.card:nth-child(3){
    border-left:6px solid #3b82f6;
}

/* GLOW EFFECT */
.card::before{
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    background:linear-gradient(120deg,transparent,#60a5fa,transparent);
    top:-100%;
    left:-100%;
    opacity:0.08;
    transition:0.5s;
}

.card:hover::before{
    top:0;
    left:0;
}

/* RESPONSIVE */
@media(max-width:768px){
    .main{
        margin-left:200px;
    }
}

</style>

<div class="main">

    <h2>📊 Daily Financial Report</h2>

    <div class="grid">

        <div class="card">
            <h3>💰 Total Sales</h3>
            <p>Rs. 50,000</p>
        </div>

        <div class="card">
            <h3>💸 Expenses</h3>
            <p>Rs. 10,000</p>
        </div>

        <div class="card">
            <h3>📈 Profit</h3>
            <p>Rs. 40,000</p>
        </div>

    </div>

</div>

<?= view('layout/footer') ?>