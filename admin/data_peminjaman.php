<?php

session_start();
include "../config/database.php";

if($_SESSION['role'] != 'admin'){
    die("Akses ditolak!");
}

$query = mysqli_query($conn,
"SELECT
p.*,
u.username,
b.judul
FROM peminjaman p
JOIN users u ON p.user_id=u.id
JOIN buku b ON p.buku_id=b.id
ORDER BY p.id DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Peminjaman</title>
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
    --amber:#fbbf24;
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

.container{
    width:95%;
    max-width:1150px;
    margin:40px auto;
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

.eyebrow .dot{
    width:6px;
    height:6px;
    border-radius:50%;
    background:var(--mint);
    box-shadow:0 0 8px var(--mint);
}

h2{
    font-family:'Space Grotesk', sans-serif;
    font-size:24px;
    font-weight:700;
    margin-bottom:22px;
}

.toolbar{
    margin-bottom:22px;
}

.btn{
    text-decoration:none;
    display:inline-block;
    padding:10px 18px;
    border-radius:8px;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:13px;
    letter-spacing:0.02em;
    background:transparent;
    color:var(--mint);
    border:1px solid var(--panel-border);
    transition:transform .15s ease, border-color .2s ease, box-shadow .2s ease;
}

.btn:hover{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.1);
}

.btn:active{ transform:scale(0.97); }

.table-wrap{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    overflow:hidden;
    position:relative;
}

.table-wrap::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0;
    height:3px;
    background:linear-gradient(90deg, transparent, var(--mint), transparent);
    opacity:0.6;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    padding:14px 16px;
    text-align:left;
    font-size:13px;
    border-bottom:1px solid var(--panel-border);
}

table th{
    background:#0a0e0d;
    color:var(--mint-dim);
    font-family:'Space Grotesk', sans-serif;
    font-size:11px;
    letter-spacing:0.08em;
    text-transform:uppercase;
    font-weight:700;
}

table tr:last-child td{
    border-bottom:none;
}

table tbody tr{
    transition:background .15s ease;
}

table tbody tr:hover{
    background:rgba(94,234,212,0.04);
}

table td{
    color:var(--text);
}

.status-badge{
    display:inline-flex;
    align-items:center;
    font-size:12px;
    font-weight:600;
    padding:4px 10px;
    border-radius:999px;
}

.status-dipinjam{
    color:var(--amber);
    background:rgba(251,191,36,0.1);
}

.status-dikembalikan{
    color:var(--mint);
    background:rgba(94,234,212,0.1);
}

@media (max-width: 800px){
    .table-wrap{ overflow-x:auto; }
    table{ min-width:760px; }
}

</style>

</head>
<body>

<div class="container">

<div class="eyebrow"><span class="dot"></span>Rekap Transaksi</div>
<h2>Data Peminjaman Buku</h2>

<div class="toolbar">
<a href="dashboard.php" class="btn">
Kembali Dashboard
</a>
</div>

<div class="table-wrap">
<table>

<tr>
<th>No</th>
<th>User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>

<?php
$no=1;

while($row=mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['judul'] ?></td>
<td><?= $row['tanggal_pinjam'] ?></td>
<td><?= $row['tanggal_kembali'] ?? '-' ?></td>
<td>
<span class="status-badge status-<?= $row['status'] ?>">
<?= ucfirst($row['status']) ?>
</span>
</td>

</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>