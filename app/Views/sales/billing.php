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

/* GRID LAYOUT */
.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

/* CARD DESIGN */
.card{
    background:rgba(255,255,255,0.85);
    backdrop-filter:blur(10px);
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid rgba(255,255,255,0.4);
}

/* HEADINGS */
.card h3{
    font-size:16px;
    margin-bottom:15px;
    color:#334155;
}

/* ITEMS */
.card p{
    padding:8px 0;
    border-bottom:1px dashed #e2e8f0;
    color:#475569;
    font-size:14px;
}

/* TOTAL STYLE */
.card h3:last-of-type{
    margin-top:15px;
    font-size:18px;
    color:#0f172a;
}

/* BUTTON */
.btn{
    margin-top:15px;
    padding:12px 16px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    color:#fff;
    transition:0.3s;
}

/* BLUE BUTTON */
.btn{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    box-shadow:0 8px 20px rgba(37,99,235,0.25);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(37,99,235,0.35);
}

/* SECOND CARD SPECIAL LOOK */
.grid .card:nth-child(2){
    border-left:5px solid #f59e0b;
}

/* FIRST CARD SPECIAL LOOK */
.grid .card:nth-child(1){
    border-left:5px solid #22c55e;
}

/* RESPONSIVE */
@media(max-width:768px){
    .grid{
        grid-template-columns:1fr;
    }
}

</style>

<div class="main">

    <h2>🧾 Billing / POS System</h2>

    <div class="grid">

        <!-- PRODUCTS -->
        <div class="card">

            <h3>🛞 Products & Services</h3>

            <p>Wheel Alignment - Rs.2500</p>
            <p>Tyre Patch - Rs.500</p>
            <p>Wheel Balancing - Rs.1500</p>

            <button class="btn">➕ Add Item</button>

        </div>

        <!-- INVOICE -->
        

    </div>

</div>

<?= view('layout/footer') ?>