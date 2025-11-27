<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Mode edit atau tambah
$mode = isset($_GET['id']) ? 'edit' : 'add';
$row = null;

if ($mode == 'edit') {
    $id = $_GET['id'];
    $result = $koneksi->query("SELECT * FROM tbl_menu WHERE id=$id");
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?php echo $mode == 'edit' ? 'Edit Menu' : 'Tambah Menu'; ?> - Miwoo's Caffe Add Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(180deg, #fff9c4, #fffbe9); /* pudding kuning */
    font-family: "Poppins", sans-serif;
    color: #4e342e;
    margin: 0;
    padding: 0;
  }

  /* Navbar */
  .navbar {
    background: linear-gradient(90deg, #d4a373, #e6b980); /* karamel */
    padding: 14px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 4px solid #f6e58d;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
  .navbar-brand {
    font-weight: 900;
    font-size: 24px;
    color: #fffde7;
    display: flex;
    align-items: center;
    text-shadow: 2px 2px 4px rgba(78,52,46,0.4);
  }
  .navbar-brand img {
    height: 42px;
    margin-right: 10px;
  }
  .nav-links {
    display: flex;
    gap: 24px;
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

  /* Container */
  .container {
    max-width: 650px;
    margin: 50px auto;
    background: #fffef9;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    border: 2px solid #f6e58d;
    animation: fadeIn 1s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  h1 {
    text-align: center;
    font-weight: 800;
    color: #8d5524;
    margin-bottom: 30px;
    animation: bounceText 3s infinite ease-in-out;
  }

  @keyframes bounceText {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-6px) scale(1.03); }
  }

  /* Tombol */
  .btn-shin {
    background: #d4a373;
    border: none;
    border-radius: 10px;
    color: #fffdf0;
    font-weight: 700;
    padding: 10px 22px;
    transition: all 0.3s ease;
    box-shadow: 2px 4px 8px rgba(0,0,0,0.2);
  }
  .btn-shin:hover {
    background: #b5835a;
    transform: scale(1.08) rotate(-2deg);
  }

  .btn-cancel {
    background: #6c757d;
    color: #fff;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
    border: none;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: 0.3s;
  }
  .btn-cancel:hover {
    background: #5c636a;
    color: #fff;
    transform: scale(1.05);
    text-decoration: none;
  }

  .button-group {
    display: flex;
    gap: 14px;
    justify-content: flex-end;
    margin-top: 25px;
  }

  /* Gambar menu */
  .menu-thumb {
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #f6e58d;
    margin-bottom: 14px;
    display: block;
    transition: transform 0.3s ease;
  }
  .menu-thumb:hover {
    transform: scale(1.05) rotate(-2deg);
  }
</style>
</head>
<body>

<nav class="navbar">
  <a class="navbar-brand" href="beranda.php"> Miwoo's Caffe Add Menu
  </a>
  <div class="ms-auto nav-links">
    <a class="nav-link" href="beranda.php">Menu</a>
    <a class="nav-link" href="kategori.php">Kategori</a>
    <a class="nav-link" href="pesanan.php">Pesanan</a>
    <a class="nav-link" href="pilihan.php">Logout</a>
  </div>
</nav>

<div class="container">
  <h1><?php echo $mode == 'edit' ? 'Edit Menu' : 'Tambah Menu'; ?></h1>

  <form method="POST" enctype="multipart/form-data" action="proses.php">
    <?php if ($mode == 'edit'): ?>
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <?php endif; ?>

    <div class="mb-3">
      <label for="nama" class="form-label">Nama Menu</label>
      <input type="text" id="nama" name="nama" class="form-control" value="<?php echo $mode == 'edit' ? htmlspecialchars($row['nama']) : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label for="harga" class="form-label">Harga</label>
      <input type="number" id="harga" name="harga" class="form-control" value="<?php echo $mode == 'edit' ? htmlspecialchars($row['harga']) : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label for="kategori" class="form-label">Kategori</label>
      <select id="kategori" name="kategori" class="form-select" required>
        <option value="" disabled <?php echo $mode == 'add' ? 'selected' : ''; ?>>Pilih Kategori</option>
        <option value="Food" <?php echo ($mode == 'edit' && $row['kategori'] == 'Food') ? 'selected' : ''; ?>>Food</option>
        <option value="Drinks" <?php echo ($mode == 'edit' && $row['kategori'] == 'Drinks') ? 'selected' : ''; ?>>Drinks</option>
        <option value="Snacks" <?php echo ($mode == 'edit' && $row['kategori'] == 'Snacks') ? 'selected' : ''; ?>>Snacks</option>
      </select>
    </div>

    <?php if ($mode == 'edit' && $row['img']): ?>
    <div class="mb-3">
      <label class="form-label">Foto Menu Saat Ini</label><br>
      <img src="uploads/<?php echo htmlspecialchars($row['img']); ?>" alt="Foto Menu" class="menu-thumb">
    </div>
    <?php endif; ?>

    <div class="mb-3">
      <label for="img" class="form-label"><?php echo $mode == 'edit' ? 'Ganti Foto Menu' : 'Foto Menu'; ?></label>
      <input type="file" id="img" name="img" class="form-control" accept="image/*" <?php echo $mode == 'add' ? 'required' : ''; ?>>
      <?php if ($mode == 'edit'): ?>
        <small class="text-muted">Kosongkan jika tidak ingin ganti foto</small>
      <?php endif; ?>
    </div>

    <div class="button-group">
      <a href="beranda.php" class="btn-cancel">← Kembali</a>
      <button type="submit" name="<?php echo $mode == 'edit' ? 'update' : 'tambah'; ?>" class="btn-shin">
        <?php echo $mode == 'edit' ? ' Simpan Perubahan' : 'Tambah Menu'; ?>
      </button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
