<?php

session_start();

include "../config/database.php";

if(!isset($_SESSION['temp_user_id'])){
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['temp_user_id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'");
$user = mysqli_fetch_assoc($query);

$secretKey = $user['secret_key'];

$issuer = "Perpustakaan";

$otpUrl = "otpauth://totp/" .
           urlencode($issuer . ":" . $user['username']) .
           "?secret=" . $secretKey .
           "&issuer=" . urlencode($issuer);

$qrCodeUrl =
"https://api.qrserver.com/v1/create-qr-code/?size=300x300&data="
. urlencode($otpUrl);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup Google Authenticator</title>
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
    max-width:440px;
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

  .steps{
    display:flex;
    gap:14px;
    margin-bottom:22px;
  }

  .step{
    flex:1;
    background:#0a0e0d;
    border:1px solid var(--panel-border);
    border-radius:8px;
    padding:10px 12px;
    font-size:11px;
    color:var(--muted);
  }

  .step b{
    display:block;
    color:var(--mint-dim);
    font-family:'Space Grotesk', sans-serif;
    font-size:12px;
    margin-bottom:4px;
  }

  .qr-wrap{
    background:#fff;
    border-radius:10px;
    padding:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:22px;
  }

  .qr-wrap img{
    width:100%;
    max-width:240px;
    height:auto;
    display:block;
  }

  .secret-label{
    font-size:11px;
    letter-spacing:0.08em;
    text-transform:uppercase;
    color:var(--muted);
    margin-bottom:8px;
  }

  .secret-box{
    background:#0a0e0d;
    border:1px solid var(--panel-border);
    border-radius:8px;
    padding:13px 14px;
    font-size:14px;
    letter-spacing:0.06em;
    color:var(--mint);
    word-break:break-all;
    margin-bottom:24px;
  }

  .btn{
    display:block;
    width:100%;
    text-align:center;
    padding:13px 14px;
    border:none;
    border-radius:8px;
    background:var(--mint);
    color:#06231d;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.02em;
    text-decoration:none;
    cursor:pointer;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease;
  }

  .btn:hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
  }

  .btn:active{
    transform:scale(0.98);
  }

  @media (max-width: 460px){
    .card{ padding:28px 22px 22px; }
    .steps{ flex-direction:column; gap:8px; }
    h2{ font-size:21px; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="eyebrow"><span class="dot"></span>Langkah Keamanan Tambahan</div>
  <h2>Setup Google Authenticator</h2>
  <p class="sub">Scan QR Code di bawah ini menggunakan aplikasi Google Authenticator untuk mengaktifkan verifikasi dua langkah.</p>

  <div class="steps">
    <div class="step"><b>01</b>Buka app Authenticator</div>
    <div class="step"><b>02</b>Scan QR Code</div>
    <div class="step"><b>03</b>Klik tombol di bawah</div>
  </div>

  <div class="qr-wrap">
    <img src="<?php echo $qrCodeUrl; ?>" alt="QR Code Google Authenticator">
  </div>

  <div class="secret-label">Atau masukkan secret key secara manual</div>
  <div class="secret-box"><?php echo $secretKey; ?></div>

  <a href="verify_otp.php" class="btn">Saya Sudah Scan QR Code</a>
</div>

</body>
</html>