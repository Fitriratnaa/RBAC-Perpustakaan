<?php

include "../config/database.php";
require_once "../vendor/autoload.php";

use PragmaRX\Google2FA\Google2FA;

$google2fa = new Google2FA();

if(isset($_POST['register'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Generate Secret Key untuk Google Authenticator
    $secretKey = $google2fa->generateSecretKey();

    // Cek username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        echo "<script>alert('Username sudah digunakan!');</script>";

    }else{

        $query = "INSERT INTO users(username, password, role, secret_key)
                  VALUES('$username', '$password', 'user', '$secretKey')";

        if(mysqli_query($conn, $query)){

            echo "<script>
                    alert('Registrasi berhasil!');
                    window.location='login.php';
                  </script>";

        }else{

            echo "<script>alert('Registrasi gagal!');</script>";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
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
    max-width:420px;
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
    font-size:26px;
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
    margin-bottom:18px;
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
  input[type="password"]{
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

  input[type="text"]::placeholder,
  input[type="password"]::placeholder{
    color:#475850;
  }

  input[type="text"]:focus,
  input[type="password"]:focus{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.12);
  }

  button[type="submit"]{
    width:100%;
    margin-top:8px;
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

  .footer-link{
    text-align:center;
    margin-top:22px;
    font-size:13px;
    color:var(--muted);
  }

  .footer-link a{
    color:var(--mint);
    text-decoration:none;
    border-bottom:1px solid rgba(94,234,212,0.3);
    transition:border-color .2s ease;
  }

  .footer-link a:hover{
    border-color:var(--mint);
  }

  .badge-2fa{
    display:inline-flex;
    align-items:center;
    gap:6px;
    margin-top:24px;
    padding:8px 12px;
    border:1px dashed var(--panel-border);
    border-radius:8px;
    font-size:11px;
    color:var(--muted);
    width:100%;
    justify-content:center;
  }

  @media (max-width: 420px){
    .card{ padding:28px 22px 22px; }
    h2{ font-size:22px; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="eyebrow"><span class="dot"></span>Secure Account Setup</div>
  <h2>Daftar Akun</h2>
  <p class="sub">Buat akun baru. Kamu akan menerima kunci Google Authenticator setelah registrasi berhasil.</p>

  <form method="POST">

    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="cth: budi_santoso" required>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required>
    </div>

    <button type="submit" name="register">Daftar</button>
  </form>

  <div class="badge-2fa">🔒 Dilindungi dengan Google Authenticator (2FA)</div>

  <div class="footer-link">
    Sudah punya akun? <a href="login.php">Login di sini</a>
  </div>
</div>

</body>
</html>