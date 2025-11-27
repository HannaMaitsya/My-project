<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>index</title>
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%;font-family:"Comic Sans MS",sans-serif;color:#fff}

  body {
    background: url("img/plh.gif") no-repeat center center fixed;
    background-size: cover;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
  }

  /* Judul */
  .welcome {
    font-family: 'Baloo 2', cursive;
    font-size:36px;
    font-weight:700;
    color:#FFD966; /* kuning pastel */
    margin-bottom:50px;
    text-shadow:3px 4px 8px rgba(0,0,0,0.6);
    animation: fadeIn 2s ease-in-out;
  }

  /* Container icon menu */
  .menu-container {
    display:flex;
    gap:80px;
    align-items:center;
    justify-content:center;
    z-index:5;
  }

  .menu-btn {
    display:flex;
    flex-direction:column;
    align-items:center;
    text-decoration:none;
    color:#fff;
    font-weight:bold;
    font-size:20px;
    transition: transform .2s ease;
  }

  .menu-btn img {
    width:180px;
    height:180px;
    border-radius:30px;
    box-shadow:0 8px 18px rgba(0,0,0,0.5);
    margin-bottom:12px;
    transition: transform .3s ease, box-shadow .3s ease;
    animation: fadeInUp 1.5s ease;
  }

  .menu-btn:hover img {
    transform: scale(1.1) translateY(-5px);
    box-shadow:0 14px 26px rgba(0,0,0,0.6);
  }

  .menu-btn span {
    text-shadow:1px 2px 4px rgba(0,0,0,0.9);
  }

  @media(max-width:600px){
    .menu-container{ flex-direction:column; gap:40px; }
    .menu-btn img { width:140px; height:140px; }
  }

  /* Animasi */
  @keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
  }

  @keyframes fadeInUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
  }
</style>
</head>
<body>

  <h1 class="welcome">SELAMAT DATANG DI MIWOO'S CAFFE</h1>

  <div class="menu-container">
    <a href="login.php" class="menu-btn">
      <img src="img/admin.gif" alt="Admin">
      <span>Admin</span>
    </a>
    <a href="meja.php" class="menu-btn">
      <img src="img/user.gif" alt="Users">
      <span>Users</span>
    </a>
  </div>

</body>
</html>
