<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Koneksi database
include 'koneksi.php';

// Pastikan folder uploads ada
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda Admin - Miwoo's</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(180deg, #fff8dc, #fffdf5); /* pudding vibes */
    font-family: "Poppins", sans-serif;
    color: #5c3d2e;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  /* Navbar */
  .navbar {
    background: linear-gradient(90deg, #d4a373, #e6b980);
    padding: 14px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 5px solid #f6e58d;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
  }
  .navbar-brand {
    font-weight: 900;
    font-size: 28px;
    color: #fff8e1;
    display: flex;
    align-items: center;
    letter-spacing: 1px;
    text-shadow: 3px 3px 6px rgba(92,61,46,0.5);
  }
  .nav-links {
    display: flex;
    gap: 28px;
  }
  .nav-link {
    color: #fffde7 !important;
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
    position: relative;
  }
  .nav-link:hover {
    color: #ffe082 !important;
  }
  .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 3px;
    background: #ffe082;
    transition: width 0.3s;
    border-radius: 2px;
  }
  .nav-link:hover::after {
    width: 100%;
  }

  /* Judul */
  h1, h3 {
    text-align: center;
    font-weight: 800;
    color: #8d5524;
    margin: 25px 0;
    animation: bounceText 3s ease-in-out infinite;
  }

  @keyframes bounceText {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-8px) scale(1.05); }
  }

  /* Card */
  .card-shin {
    background: #fffdf5;
    border-radius: 20px;
    padding: 22px;
    box-shadow: 0 10px 18px rgba(0,0,0,0.12);
    border: 2px solid #f6e58d;
    transition: transform 0.25s ease;
  }
  .card-shin:hover {
    transform: translateY(-6px) scale(1.02);
  }

  /* Tombol utama */
  .btn-shin {
    background: #d4a373;
    border: none;
    border-radius: 12px;
    color: #fffdf0;
    font-weight: 700;
    padding: 10px 24px;
    transition: all 0.3s ease;
    box-shadow: 2px 4px 8px rgba(0,0,0,0.2);
  }
  .btn-shin:hover {
    background: #b5835a;
    transform: scale(1.1) rotate(-1deg);
  }

  /* Tombol edit */
  .btn-edit {
    background: #f4d35e;
    color: #5c3d2e;
    padding: 6px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
  }
  .btn-edit:hover {
    background: #f6e58d;
    transform: scale(1.1);
  }

  /* Tombol hapus */
  .btn-delete {
    background: #e57373;
    color: #fff;
    padding: 6px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
  }
  .btn-delete:hover {
    background: #ef5350;
    transform: scale(1.1);
  }

  /* Gambar menu */
  .menu-thumb {
    height: 70px;
    border-radius: 14px;
    object-fit: cover;
    border: 2px solid #f6e58d;
    background: #fffaf5;
    transition: transform 0.3s ease;
  }
  .menu-thumb:hover {
    transform: rotate(-3deg) scale(1.08);
  }

  /* Table header */
  thead {
    background: #ffecb3;
  }

  /* Hover baris tabel */
  tbody tr {
    transition: background 0.3s, transform 0.3s;
  }
  tbody tr:hover {
    background: #fff9c4;
    transform: scale(1.01);
  }

  /* Bubble dekorasi */
  .caramel-bubble {
    position: absolute;
    background: rgba(244, 208, 94, 0.4);
    border-radius: 50%;
    animation: floatBubble 9s infinite ease-in-out;
  }
  .bubble1 { width: 60px; height: 60px; left: 12%; bottom: -100px; animation-delay: 0s; }
  .bubble2 { width: 40px; height: 40px; left: 45%; bottom: -150px; animation-delay: 2s; background: rgba(212,163,115,0.4); }
  .bubble3 { width: 80px; height: 80px; left: 75%; bottom: -200px; animation-delay: 4s; }

  @keyframes floatBubble {
    0% { transform: translateY(0) scale(1); opacity: 0.6; }
    50% { transform: translateY(-450px) scale(1.3); opacity: 0.3; }
    100% { transform: translateY(0) scale(1); opacity: 0.6; }
  }
</style>
</head>
<body>

<!-- Bubble dekorasi pudding caramel -->
<div class="caramel-bubble bubble1"></div>
<div class="caramel-bubble bubble2"></div>
<div class="caramel-bubble bubble3"></div>

<nav class="navbar">
  <a class="navbar-brand" href="beranda.php">
    Miwoo's Caffe Menu
  </a>
  <div class="ms-auto nav-links">
    <a class="nav-link" href="beranda.php">Menu</a>
    <a class="nav-link" href="kategori.php">Kategori</a>
    <a class="nav-link" href="pesanan.php">Pesanan</a>
    <a class="nav-link" href="pilihan.php">Logout</a>
  </div>
</nav>

<div class="container-fluid py-4">
  <!-- Tombol Tambah -->
  <div class="d-flex justify-content-end mb-3">
    <a href="form_menu.php" class="btn-shin">+ Tambah Menu</a>
  </div>

  <!-- Tabel Menu -->
  <div class="card-shin">
    <div class="table-responsive">
      <table class="table text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $koneksi->query("SELECT * FROM tbl_menu ORDER BY id DESC");
          $no = 1;
          while($row = $result->fetch_assoc()){
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <?php if($row['img']) { ?>
                <img src="uploads/<?= $row['img'] ?>" class="menu-thumb" alt="thumb">
              <?php } ?>
            </td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($row['kategori'] ?? 'Kategori belum ada') ?></td>
            <td>
              <a href="form_menu.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
              <a href="proses.php?hapus=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus menu ini?')">Hapus</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
