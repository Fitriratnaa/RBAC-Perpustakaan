<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Peminjaman Buku Perpustakaan</title>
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

  *{ margin:0; padding:0; box-sizing:border-box; }

  body{
    min-height:100vh;
    background:
      radial-gradient(circle at 15% 20%, rgba(94,234,212,0.07), transparent 40%),
      radial-gradient(circle at 85% 80%, rgba(94,234,212,0.06), transparent 45%),
      var(--bg);
    font-family:'JetBrains Mono', monospace;
    color:var(--text);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:24px;
  }

  .container{
    width:100%;
    max-width:640px;
    background:var(--panel);
    border:1px solid var(--panel-border);
    border-radius:16px;
    padding:48px 40px 36px;
    text-align:center;
    position:relative;
    overflow:hidden;
    box-shadow:0 30px 60px -20px rgba(0,0,0,0.6);
  }

  .container::before{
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
    justify-content:center;
    gap:8px;
    font-size:11px;
    letter-spacing:0.18em;
    color:var(--mint-dim);
    text-transform:uppercase;
    margin-bottom:18px;
  }

  .eyebrow .dot{
    width:6px;
    height:6px;
    border-radius:50%;
    background:var(--mint);
    box-shadow:0 0 8px var(--mint);
  }

  .icon{
    width:64px;
    height:64px;
    margin:0 auto 22px;
    border-radius:14px;
    background:rgba(94,234,212,0.1);
    border:1px solid var(--panel-border);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
  }

  h1{
    font-family:'Space Grotesk', sans-serif;
    font-size:28px;
    font-weight:700;
    letter-spacing:-0.01em;
    color:var(--text);
    margin-bottom:14px;
    line-height:1.3;
  }

  p{
    color:var(--muted);
    margin-bottom:30px;
    line-height:1.7;
    font-size:14px;
    max-width:480px;
    margin-left:auto;
    margin-right:auto;
  }

  .actions{
    display:flex;
    gap:12px;
    justify-content:center;
    flex-wrap:wrap;
    margin-bottom:30px;
  }

  .btn{
    display:inline-block;
    text-decoration:none;
    padding:13px 28px;
    border-radius:8px;
    font-family:'Space Grotesk', sans-serif;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.02em;
    transition:transform .15s ease, background .2s ease, box-shadow .2s ease, border-color .2s ease;
  }

  .btn.login{
    background:var(--mint);
    color:#06231d;
  }

  .btn.login:hover{
    background:var(--mint-dim);
    box-shadow:0 8px 20px -6px rgba(94,234,212,0.4);
    transform:translateY(-1px);
  }

  .btn.register{
    background:transparent;
    color:var(--mint);
    border:1px solid var(--panel-border);
  }

  .btn.register:hover{
    border-color:var(--mint-dim);
    box-shadow:0 0 0 3px rgba(94,234,212,0.1);
    transform:translateY(-1px);
  }

  .badge-2fa{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:8px 14px;
    border:1px dashed var(--panel-border);
    border-radius:8px;
    font-size:11px;
    color:var(--muted);
    margin-bottom:26px;
  }

  .footer{
    color:#4a5d56;
    font-size:12px;
    letter-spacing:0.02em;
  }

  @media (max-width: 480px){
    .container{ padding:36px 24px 28px; }
    h1{ font-size:22px; }
    .btn{ width:100%; }
    .actions{ flex-direction:column; }
  }
</style>
</head>
<body>

<div class="container">

    <div class="icon">📚</div>

    <div class="eyebrow"><span class="dot"></span>Perpustakaan Digital</div>

    <h1>Sistem Peminjaman Buku Perpustakaan</h1>

    <p>
        Selamat datang. Sistem ini memungkinkan pengguna untuk melihat daftar buku,
        melakukan peminjaman, pengembalian buku, serta menggunakan
        keamanan login OTP Google Authenticator.
    </p>

    <div class="badge-2fa">🔒 Login terlindungi dengan Google Authenticator (2FA)</div>

    <div class="actions">
        <a href="auth/login.php" class="btn login">Login</a>
        <a href="auth/register.php" class="btn register">Register</a>
    </div>

    <div class="footer">© 2026 Sistem Perpustakaan · UAS Pemrograman Web</div>

</div>

</body>
</html>