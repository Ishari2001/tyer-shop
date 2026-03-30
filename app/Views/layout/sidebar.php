<style>

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    padding:25px 15px;
    position:fixed;
    top:0;
    left:0;
    color:#fff;
    box-shadow:2px 0 20px rgba(0,0,0,0.2);
}

/* LOGO */
.logo{
    font-size:22px;
    font-weight:700;
    color:#38bdf8;
    margin-bottom:35px;
    letter-spacing:1px;
}

/* MENU */
.menu a{
    display:flex;
    align-items:center;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:10px;
    text-decoration:none;
    color:#cbd5e1;
    font-size:14px;
    transition:0.3s;
    position:relative;
}

/* HOVER EFFECT */
.menu a:hover{
    background:rgba(56,189,248,0.15);
    color:#ffffff;
    transform:translateX(6px);
}

/* ACTIVE LOOK (optional) */
.menu a.active{
    background:#38bdf8;
    color:#0f172a;
    font-weight:600;
}

/* SMALL LEFT BAR EFFECT */
.menu a::before{
    content:'';
    position:absolute;
    left:0;
    top:0;
    height:100%;
    width:4px;
    background:transparent;
    border-radius:0 6px 6px 0;
    transition:0.3s;
}

.menu a:hover::before{
    background:#38bdf8;
}

</style>

<div class="sidebar">

    <div class="logo">TyrePOS</div>

    <div class="menu">
    <a href="<?= base_url('dashboard') ?>">Dashboard</a>
    <a href="<?= base_url('inventory') ?>">Inventory</a>
    <a href="<?= base_url('services') ?>">Services</a>
    <a href="<?= base_url('billing') ?>">Billing</a>
    <a href="<?= base_url('reports') ?>">Reports</a>
</div>

</div>