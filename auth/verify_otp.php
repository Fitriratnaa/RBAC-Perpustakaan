<?php

session_start();

include "../config/database.php";
require_once "../vendor/autoload.php";

use PragmaRX\Google2FA\Google2FA;

if (!isset($_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit;
}

$google2fa = new Google2FA();

$userId = $_SESSION['temp_user_id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$userId'");
$user = mysqli_fetch_assoc($query);

if(isset($_POST['verify'])){

    $otp = $_POST['otp'];

    $valid = $google2fa->verifyKey(
        $user['secret_key'],
        $otp
    );

    if($valid){
        mysqli_query(
$conn,
"UPDATE users
SET otp_enabled = 1
WHERE id = '$userId'"
);


        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        unset($_SESSION['temp_user_id']);

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        }else{
            header("Location: ../user/dashboard.php");
        }

        exit;

    }else{

        echo "<script>alert('Kode OTP salah!');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasi OTP</title>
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
    max-width:400px;
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:14px;
    padding:36px 32px 28px;
    position:relative;
    overflow:hidden;
    box-shadow:0 30px 60px -20px rgba(0,0,0,0.6);
    text-align:center;
  }

  .card::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0;
    height:3px;
    background:linear-gradient(90deg, transparent, var(--mint), transparent);
    opacity:0.7;
  }

  .icon{
    width:48px;
    height:48px;
    margin:0 auto 18px;
    border-radius:12px;
    background:rgba(94,234,212,0.1);
    border:1px solid var(--panel-border);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
  }

  .eyebrow{
    display:flex;
    align-items:center;
    justify-content:center;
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
    margin:0 0 28px;
    line-height:1.5;
  }

  .field{
    margin-bottom:22px;
    text-align:left;
  }

  label{
    display:block;
    font-size:11px;
    letter-spacing:0.08em;
    text-transform:uppercase;
    color:var(--muted);
    margin-bottom:10px;
    text-align:center;
  }

  input[name="otp"]{
    width:100%;
    background:#0a0e0d;
    border:1px solid var(--panel-border);
    border-radius:8px;
    padding:16px 14px;
    font-family:'JetBrains Mono', monospace;
    font-size:26px;
    letter-spacing:0.5em;
    text-align:center;
    color:var(--mint);
    outline:none;
    transition:border-color .2s ease, box-shadow .2s ease;
  }

  input[name="otp"]::placeholder{
    color:#2f4640;
    letter-spacing:0.5em;
  }

  input[name="otp"]:focus{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.12);
  }

  button[type="submit"]{
    width:100%;
    padding:13px 14px;
    border:none;
    border-radius:8px;
    background:var(--mint);
    color:#06231d;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.02em;
    cursor:pointer;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease;
  }

  button[type="submit"]:hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
  }

  button[type="submit"]:active{
    transform:scale(0.98);
  }

  .hint{
    margin-top:18px;
    font-size:12px;
    color:var(--muted);
  }

  @media (max-width: 420px){
    .card{ padding:28px 22px 22px; }
    h2{ font-size:21px; }
    input[name="otp"]{ font-size:22px; letter-spacing:0.35em; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="icon">🔐</div>
  <div class="eyebrow"><span class="dot"></span>Verifikasi Dua Langkah</div>
  <h2>Masukkan Kode OTP</h2>
  <p class="sub">Buka aplikasi Google Authenticator dan masukkan 6 digit kode yang ditampilkan.</p>

  <form method="POST">
    <div class="field">
      <label for="otp">Kode OTP</label>
      <input type="text" id="otp" name="otp" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="000000" required>
    </div>

    <button type="submit" name="verify">Verifikasi</button>
  </form>

  <p class="hint">Kode berganti setiap 30 detik.</p>
</div>

</body>
</html>