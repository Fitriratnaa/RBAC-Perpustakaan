<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    die("Akses ditolak!");
}

$totalBuku = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM buku")
);

$totalUser = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'")
);

$totalPinjam = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>

:root{
    --bg:#0b0f0e;
    --panel:#111715;
    --panel-border:#1f2b27;
    --mint:#5eead4;
    --mint-dim:#2dd4bf;
    --text:#e6f2ef;
    --muted:#7e9690;
    --danger:#f87171;
    --danger-dim:#ef4444;
}

*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:'JetBrains Mono', monospace;
    background:
      radial-gradient(circle at 15% 10%, rgba(94,234,212,0.06), transparent 40%),
      radial-gradient(circle at 85% 90%, rgba(94,234,212,0.05), transparent 45%),
      var(--bg);
    color:var(--text);
    min-height:100vh;
}

.navbar{
    background:var(--panel);
    border-bottom:1px solid var(--panel-border);
    padding:20px 24px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.navbar .dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:var(--mint);
    box-shadow:0 0 8px var(--mint);
}

.navbar h2{
    font-family:'Space Grotesk', sans-serif;
    font-size:18px;
    font-weight:700;
    letter-spacing:-0.01em;
}

.container{
    max-width:1000px;
    margin:36px auto;
    padding:0 20px 40px;
}

.eyebrow{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:11px;
    letter-spacing:0.18em;
    color:var(--mint-dim);
    text-transform:uppercase;
    margin-bottom:10px;
}

h3.greeting{
    font-family:'Space Grotesk', sans-serif;
    font-size:22px;
    font-weight:700;
    color:var(--text);
    margin-bottom:28px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:18px;
    margin-bottom:34px;
}

.card{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:24px 24px 22px;
    position:relative;
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0;
    height:3px;
    background:linear-gradient(90deg, transparent, var(--mint), transparent);
    opacity:0.6;
}

.card h3{
    font-size:11px;
    letter-spacing:0.1em;
    text-transform:uppercase;
    color:var(--muted);
    margin-bottom:14px;
    font-weight:600;
}

.card h1{
    font-family:'Space Grotesk', sans-serif;
    font-size:38px;
    font-weight:700;
    color:var(--mint);
}

.menu{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    display:inline-block;
    padding:12px 20px;
    border-radius:8px;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:13px;
    letter-spacing:0.02em;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease, border-color .2s ease;
}

.btn:active{ transform:scale(0.97); }

.btn:not(.logout){
    background:var(--mint);
    color:#06231d;
}
.btn:not(.logout):hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
}

.btn.logout{
    background:transparent;
    color:var(--danger);
    border:1px solid var(--panel-border);
}
.btn.logout:hover{
    border-color:var(--danger-dim);
    box-shadow:0 0 0 3px rgba(248,113,113,0.1);
}

@media (max-width: 480px){
    .menu{ flex-direction:column; }
    .btn{ text-align:center; }
}

</style>

</head>
<body>

<div class="navbar">
    <span class="dot"></span>
    <h2>📚 Dashboard Admin</h2>
</div>

<div class="container">

    <div class="eyebrow">Panel Admin</div>
    <h3 class="greeting">Selamat Datang, <?php echo $_SESSION['username']; ?></h3>

    <div class="cards">

        <div class="card">
            <h3>Total Buku</h3>
            <h1><?php echo $totalBuku['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total User</h3>
            <h1><?php echo $totalUser['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Peminjaman</h3>
            <h1><?php echo $totalPinjam['total']; ?></h1>
        </div>

    </div>

    <div class="menu">

        <a href="buku.php" class="btn">
            Kelola Buku
        </a>

        <a href="data_peminjaman.php" class="btn">
            Data Peminjaman
        </a>

        <a href="../auth/logout.php" class="btn logout">
            Logout
        </a>

    </div>

</div>

</body>
</html>