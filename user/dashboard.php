<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != 'user'){
    die("Akses ditolak!");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User</title>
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
    min-height:100vh;
    background:
      radial-gradient(circle at 15% 10%, rgba(94,234,212,0.06), transparent 40%),
      radial-gradient(circle at 85% 90%, rgba(94,234,212,0.05), transparent 45%),
      var(--bg);
    font-family:'JetBrains Mono', monospace;
    color:var(--text);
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

  .navbar h1{
    font-family:'Space Grotesk', sans-serif;
    font-size:18px;
    font-weight:700;
    letter-spacing:-0.01em;
  }

  .navbar .dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:var(--mint);
    box-shadow:0 0 8px var(--mint);
  }

  .container{
    width:90%;
    max-width:1000px;
    margin:36px auto;
  }

  .welcome-card{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:28px 30px;
    margin-bottom:28px;
    position:relative;
    overflow:hidden;
  }

  .welcome-card::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0;
    height:3px;
    background:linear-gradient(90deg, transparent, var(--mint), transparent);
    opacity:0.6;
  }

  .eyebrow{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:11px;
    letter-spacing:0.18em;
    color:var(--mint-dim);
    text-transform:uppercase;
    margin-bottom:12px;
  }

  .welcome-card h2{
    font-family:'Space Grotesk', sans-serif;
    font-size:22px;
    font-weight:700;
    color:var(--text);
    margin-bottom:8px;
  }

  .welcome-card p{
    color:var(--muted);
    font-size:13px;
    line-height:1.6;
  }

  .menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:18px;
  }

  .card{
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:26px 22px;
    text-align:center;
    transition:border-color .2s ease, transform .2s ease;
  }

  .card:hover{
    border-color:var(--mint-dim);
    transform:translateY(-2px);
  }

  .card .card-icon{
    width:48px;
    height:48px;
    margin:0 auto 16px;
    border-radius:12px;
    background:rgba(94,234,212,0.1);
    border:1px solid var(--panel-border);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
  }

  .card h3{
    font-family:'Space Grotesk', sans-serif;
    font-size:15px;
    font-weight:700;
    color:var(--text);
    margin-bottom:10px;
  }

  .card p{
    font-size:12px;
    color:var(--muted);
    margin-bottom:20px;
    line-height:1.6;
  }

  .btn{
    display:inline-block;
    width:100%;
    text-decoration:none;
    padding:11px 18px;
    border-radius:8px;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:13px;
    letter-spacing:0.02em;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease;
  }

  .btn-buku{
    background:var(--mint);
    color:#06231d;
  }
  .btn-buku:hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
  }

  .btn-riwayat{
    background:transparent;
    color:var(--mint);
    border:1px solid var(--panel-border);
  }
  .btn-riwayat:hover{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.1);
  }

  .btn-logout{
    background:transparent;
    color:var(--danger);
    border:1px solid var(--panel-border);
  }
  .btn-logout:hover{
    border-color:var(--danger-dim);
    box-shadow:0 0 0 3px rgba(248,113,113,0.1);
  }

  .btn:active{
    transform:scale(0.98);
  }

  .footer{
    text-align:center;
    margin-top:30px;
    color:#4a5d56;
    font-size:12px;
  }

  @media (max-width: 480px){
    .container{ width:92%; margin:24px auto; }
    .welcome-card{ padding:22px 20px; }
  }
</style>
</head>
<body>

    <div class="navbar">
        <span class="dot"></span>
        <h1>📚 Sistem Perpustakaan</h1>
    </div>

    <div class="container">

        <div class="welcome-card">
            <div class="eyebrow">Dashboard Pengguna</div>
            <h2>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h2>
            <p>
                Silakan gunakan menu di bawah untuk melihat daftar buku,
                riwayat peminjaman, atau keluar dari sistem.
            </p>
        </div>

        <div class="menu">

            <div class="card">
                <div class="card-icon">📖</div>
                <h3>Daftar Buku</h3>
                <p>
                    Lihat semua buku yang tersedia dan lakukan peminjaman.
                </p>

                <a href="daftar_buku.php" class="btn btn-buku">
                    Lihat Buku
                </a>
            </div>

            <div class="card">
                <div class="card-icon">📋</div>
                <h3>Riwayat Peminjaman</h3>
                <p>
                    Lihat riwayat buku yang pernah Anda pinjam.
                </p>

                <a href="riwayat.php" class="btn btn-riwayat">
                    Lihat Riwayat
                </a>
            </div>

            <div class="card">
                <div class="card-icon">🚪</div>
                <h3>Logout</h3>
                <p>
                    Keluar dari sistem perpustakaan dengan aman.
                </p>

                <a href="../auth/logout.php" class="btn btn-logout">
                    Logout
                </a>
            </div>

        </div>

        <div class="footer">
            <p>© 2026 Sistem Peminjaman Buku Perpustakaan</p>
        </div>

    </div>

</body>
</html>