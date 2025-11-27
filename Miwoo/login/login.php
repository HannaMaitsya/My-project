<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login</title>
<!-- Google Font fun & friendly -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600&display=swap" rel="stylesheet">
<style>
  * {margin:0; padding:0; box-sizing:border-box;}
  body,html {height:100%; font-family:"Baloo 2", sans-serif;}

  /* Background pakai GIF */
  body {
    background: url("img/log.gif") no-repeat center center fixed;
    background-size: cover;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  /* Card login */
  .card {
    width:420px;
    background: rgba(255, 248, 220, 0.85); /* creamy pudding */
    padding:40px 30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 45px rgba(100,70,40,0.4);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border:2px solid rgba(255, 221, 136, 0.7);
    animation: fadeIn 1.3s ease;
  }

  /* Logo bulat */
  .logo {
    width:110px;
    height:110px;
    border-radius:50%;
    margin:0 auto 20px;
    overflow:hidden;
    border:4px solid #a0522d;
    box-shadow:0 0 15px rgba(160,82,45,0.6);
    background:#fff;
  }
  .logo img {
    width:100%;
    height:100%;
    object-fit:cover;
  }

  .card h2 {
    margin-bottom:8px;
    font-size:26px;
    color:#5a3e2b;
    text-shadow:1px 2px 3px rgba(255,255,200,0.8);
  }

  .card p {
    margin-bottom:22px;
    font-size:15px;
    color:#7b4f2c;
  }

  .card input[type=text],
  .card input[type=password] {
    width:100%;
    padding:14px 16px;
    margin-bottom:16px;
    border-radius:12px;
    border:2px solid #d7a86e;
    outline:none;
    background:rgba(255,255,255,0.9);
    color:#5a3e2b;
    font-size:15px;
    transition:0.2s;
  }
  .card input[type=text]:focus,
  .card input[type=password]:focus {
    border-color:#ffb84d;
    box-shadow:0 0 8px rgba(255, 184, 77, 0.6);
  }
  .card input::placeholder { color:#a57c57; }

  .btn-login {
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#ffdd66,#d7883e);
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    transition:0.25s;
    font-size:17px;
    box-shadow:0 4px 12px rgba(160,82,45,0.4);
  }
  .btn-login:hover {
    filter:brightness(1.1);
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(160,82,45,0.6);
  }

  /* Animasi */
  @keyframes fadeIn {
    from {opacity:0; transform: translateY(-25px);}
    to {opacity:1; transform: translateY(0);}
  }
</style>
</head>
<body>

  <div class="card">
    <div class="logo">
      <img src="img/admin.gif" alt="Logo" />
    </div>

    <h2>Login</h2>
    <p>Masuk ke akun Anda</p>
    <form action="session_login.php" method="post">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn-login">Login</button>
    </form>
  </div>

</body>
</html>
