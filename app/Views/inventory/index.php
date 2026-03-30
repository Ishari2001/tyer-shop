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
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:#fff;
    padding:12px 18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    margin-bottom:20px;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(37,99,235,0.3);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(37,99,235,0.4);
}

/* CARD */
.card{
    background:rgba(255,255,255,0.8);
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
    overflow:hidden;
    border-radius:12px;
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
}

/* ROW HOVER */
tr:hover td{
    background:#f1f5f9;
    transition:0.2s;
}

/* STOCK STYLE */
td:nth-child(3){
    font-weight:600;
    color:#16a34a;
}

/* PRICE STYLE */
td:nth-child(4){
    font-weight:600;
    color:#2563eb;
}

</style>

<div class="main">

    <h2>🛞 Tyre Inventory</h2>

    <button class="btn">+ Add Tyre</button>

    <div class="card">

        <table>

            <tr>
                <th>Brand</th>
                <th>Size</th>
                <th>Stock</th>
                <th>Price</th>
            </tr>

            <tr>
                <td>MRF</td>
                <td>205/55</td>
                <td>20</td>
                <td>Rs.12000</td>
            </tr>

            <tr>
                <td>CEAT</td>
                <td>195/60</td>
                <td>15</td>
                <td>Rs.9800</td>
            </tr>

        </table>

    </div>

</div>

<?= view('layout/footer') ?>