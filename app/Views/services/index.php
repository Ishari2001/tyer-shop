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

/* BUTTON */
.btn{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
    padding:12px 18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    margin-bottom:20px;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(34,197,94,0.25);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(34,197,94,0.35);
}

/* CARD */
.card{
    background:rgba(255,255,255,0.85);
    backdrop-filter:blur(10px);
    border-radius:16px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid rgba(255,255,255,0.4);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:12px;
    overflow:hidden;
}

/* HEADER */
th{
    background:#0f172a;
    color:#fff;
    padding:14px;
    text-align:left;
    font-size:14px;
}

/* ROW */
td{
    padding:14px;
    border-bottom:1px solid #e2e8f0;
    color:#334155;
    font-size:14px;
}

/* HOVER EFFECT */
tr:hover td{
    background:#f1f5f9;
    transition:0.2s;
}

/* PRICE STYLE */
td:nth-child(2){
    font-weight:600;
    color:#2563eb;
}

/* SERVICE NAME STYLE */
td:nth-child(1){
    font-weight:500;
}

</style>

<div class="main">

    <h2>Services Management</h2>

    <button class="btn">+ Add Service</button>

    <div class="card">

        <table>

            <tr>
                <th>Service</th>
                <th>Price</th>
            </tr>

            <tr>
                <td>Wheel Alignment</td>
                <td>Rs.2500</td>
            </tr>

            <tr>
                <td>Tyre Patch</td>
                <td>Rs.500</td>
            </tr>

            <tr>
                <td>Wheel Balancing</td>
                <td>Rs.1500</td>
            </tr>

        </table>

    </div>

</div>

<?= view('layout/footer') ?>