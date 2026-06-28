<?php

session_start();
include "../config/database.php";

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($conn,
        "INSERT INTO buku
        (judul,penulis,penerbit,tahun,stok)
        VALUES
        ('$judul','$penulis','$penerbit','$tahun','$stok')"
    );

    header("Location: buku.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Buku</title>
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
  }

  *{ box-sizing:border-box; }

  body{
    margin:0;
    min-height:100vh;
    background:
      radial-gradient(circle at 15% 20%, rgba(94,234,212,0.06), transparent 40%),
      radial-gradient(circle at 85% 80%, rgba(94,234,212,0.05), transparent 45%),
      var(--bg);
    font-family:'JetBrains Mono', monospace;
    color:var(--text);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:24px;
  }

  .card{
    width:100%;
    max-width:460px;
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:36px 32px 28px;
    position:relative;
    overflow:hidden;
    box-shadow:0 30px 60px -20px rgba(0,0,0,0.6);
  }

  .card::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0;
    height:3px;
    background:linear-gradient(90deg, transparent, var(--mint), transparent);
    opacity:0.7;
  }

  .eyebrow{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:11px;
    letter-spacing:0.18em;
    color:var(--mint-dim);
    text-transform:uppercase;
    margin-bottom:14px;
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
    margin:0 0 4px;
    letter-spacing:-0.01em;
  }

  .sub{
    color:var(--muted);
    font-size:13px;
    margin:0 0 26px;
    line-height:1.5;
  }

  .field{
    margin-bottom:18px;
  }

  .row-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
  }

  label{
    display:block;
    font-size:11px;
    letter-spacing:0.08em;
    text-transform:uppercase;
    color:var(--muted);
    margin-bottom:8px;
  }

  input[type="text"],
  input[type="number"]{
    width:100%;
    background:#0a0e0d;
    border:1px solid var(--panel-border);
    border-radius:8px;
    padding:13px 14px;
    font-family:'JetBrains Mono', monospace;
    font-size:14px;
    color:var(--text);
    outline:none;
    transition:border-color .2s ease, box-shadow .2s ease;
  }

  input::placeholder{
    color:#475850;
  }

  input[type="text"]:focus,
  input[type="number"]:focus{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.12);
  }

  .actions{
    display:flex;
    gap:12px;
    margin-top:8px;
  }

  .btn{
    text-decoration:none;
    text-align:center;
    flex:1;
    padding:13px 14px;
    border:none;
    border-radius:8px;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.02em;
    cursor:pointer;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease, border-color .2s ease;
  }

  .btn:active{ transform:scale(0.98); }

  .btn-simpan{
    background:var(--mint);
    color:#06231d;
  }
  .btn-simpan:hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
  }

  .btn-batal{
    background:transparent;
    color:var(--muted);
    border:1px solid var(--panel-border);
  }
  .btn-batal:hover{
    border-color:var(--mint-dim);
    color:var(--mint);
  }

  @media (max-width: 420px){
    .card{ padding:28px 22px 22px; }
    h2{ font-size:21px; }
    .row-2{ grid-template-columns:1fr; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="eyebrow"><span class="dot"></span>Manajemen Katalog</div>
  <h2>Tambah Buku</h2>
  <p class="sub">Lengkapi data buku baru untuk ditambahkan ke katalog perpustakaan.</p>

  <form method="POST">

    <div class="field">
      <label for="judul">Judul</label>
      <input type="text" id="judul" name="judul" placeholder="cth: Laskar Pelangi" required>
    </div>

    <div class="field">
      <label for="penulis">Penulis</label>
      <input type="text" id="penulis" name="penulis" placeholder="cth: Andrea Hirata" required>
    </div>

    <div class="field">
      <label for="penerbit">Penerbit</label>
      <input type="text" id="penerbit" name="penerbit" placeholder="cth: Bentang Pustaka" required>
    </div>

    <div class="field row-2">
      <div>
        <label for="tahun">Tahun</label>
        <input type="number" id="tahun" name="tahun" placeholder="2024" required>
      </div>
      <div>
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" placeholder="0" required>
      </div>
    </div>

    <div class="actions">
      <a href="buku.php" class="btn btn-batal">Batal</a>
      <button type="submit" name="simpan" class="btn btn-simpan">Simpan</button>
    </div>

  </form>
</div>

</body>
</html>