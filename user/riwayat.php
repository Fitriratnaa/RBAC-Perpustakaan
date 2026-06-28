<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'user'){
    die("Akses ditolak!");
}

$userId = $_SESSION['id'];

$query = mysqli_query($conn,
    "SELECT p.*,
            b.judul
     FROM peminjaman p
     JOIN buku b ON p.buku_id = b.id
     WHERE p.user_id = '$userId'
     ORDER BY p.id DESC"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Peminjaman</title>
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
        max-width:1100px;
        margin:32px auto;
        padding:0 20px 40px;
    }

    .toolbar{
        margin-bottom:20px;
    }

    .btn{
        display:inline-block;
        text-decoration:none;
        padding:10px 18px;
        border-radius:8px;
        font-family:'Space Grotesk', sans-serif;
        font-weight:700;
        font-size:13px;
        letter-spacing:0.02em;
        transition:transform .15s ease, background .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .btn:active{ transform:scale(0.97); }

    .btn-kembali{
        background:transparent;
        color:var(--mint);
        border:1px solid var(--panel-border);
    }
    .btn-kembali:hover{
        border-color:var(--mint-dim);
        box-shadow:0 0 0 3px rgba(94,234,212,0.1);
    }

    .btn-return{
        background:var(--mint);
        color:#06231d;
        padding:8px 14px;
        font-size:12px;
    }
    .btn-return:hover{
        background:var(--mint-dim);
        box-shadow:0 6px 16px -4px rgba(94,234,212,0.4);
    }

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

    .status-pinjam,
    .status-kembali{
        display:inline-flex;
        align-items:center;
        gap:6px;
        font-size:12px;
        font-weight:600;
        padding:4px 10px;
        border-radius:999px;
    }

    .status-pinjam{
        color:var(--amber);
        background:rgba(251,191,36,0.1);
    }

    .status-kembali{
        color:var(--mint);
        background:rgba(94,234,212,0.1);
    }

    .no-action{
        color:var(--muted);
    }

    @media (max-width: 760px){
        .table-wrap{ overflow-x:auto; }
        table{ min-width:720px; }
    }

</style>

</head>
<body>

<div class="navbar">
    <span class="dot"></span>
    <h2>📚 Riwayat Peminjaman</h2>
</div>

<div class="container">

    <div class="toolbar">
        <a href="dashboard.php" class="btn btn-kembali">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="table-wrap">
        <table>

            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($query)){
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['judul']; ?></td>

                <td><?= $row['tanggal_pinjam']; ?></td>

                <td>
                    <?= $row['tanggal_kembali'] ?? '-'; ?>
                </td>

                <td>

                    <?php if($row['status'] == 'dipinjam'){ ?>

                        <span class="status-pinjam">
                            Dipinjam
                        </span>

                    <?php }else{ ?>

                        <span class="status-kembali">
                            Dikembalikan
                        </span>

                    <?php } ?>

                </td>

                <td>

                    <?php if($row['status'] == 'dipinjam'){ ?>

                        <a href="kembalikan.php?id=<?= $row['id']; ?>"
                           class="btn btn-return"
                           onclick="return confirm('Yakin ingin mengembalikan buku?')">
                            Kembalikan
                        </a>

                    <?php }else{ ?>

                        <span class="no-action">-</span>

                    <?php } ?>

                </td>

            </tr>

            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>