<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "db_tugas");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Tambah kategori
if (isset($_POST['tambah'])) {
    $kategori = $_POST['kategori'];
    $sql = "INSERT INTO tbl_kategori (kategori) VALUES ('$kategori')";
    $koneksi->query($sql);
    header("Location: kategori.php");
}

// Update kategori
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $kategori = $_POST['kategori'];
    $sql = "UPDATE tbl_kategori SET kategori='$kategori' WHERE id=$id";
    $koneksi->query($sql);
    header("Location: kategori.php");
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM tbl_kategori WHERE id=$id";
    $koneksi->query($sql);
    header("Location: kategori.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Kategori - Miwoo's</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{
    background: #fff9e6; /* kuning pastel lembut */
    font-family: "Poppins", sans-serif;
    color: #5d4037;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  /* Navbar */
  .navbar {
    background: #8d6e63; /* coklat solid */
    padding: 14px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 4px solid #fbc02d; /* kuning solid */
    box-shadow: 0 4px 8px rgba(0,0,0,0.12);
  }
  .navbar-brand {
    font-weight: 900;
    font-size: 26px;
    color: #fffde7; /* putih kekuningan */
    letter-spacing: 1px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
  }
  .nav-links {
    display: flex;
    gap: 28px;
  }
  .nav-link {
    color: #fffde7 !important;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    position: relative;
  }
  .nav-link:hover {
    color: #fbc02d !important; /* kuning */
  }

  /* underline animasi */
  .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 3px;
    background: #fbc02d;
    transition: width 0.3s;
    border-radius: 2px;
  }
  .nav-link:hover::after {
    width: 100%;
  }

  /* Card */
  .card-shin {
    background: #fff;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    border: 2px solid #fbc02d; /* garis kuning */
  }

  /* Tombol utama */
  .btn-shin {
    background: #fbc02d; /* kuning solid */
    border: none;
    border-radius: 8px;
    color: #5d4037;
    font-weight: 600;
    padding: 10px 18px;
    transition: all 0.2s ease;
  }
  .btn-shin:hover {
    background: #f9a825; /* kuning lebih gelap */
    transform: scale(1.05);
  }

  /* Tombol Edit */
  .btn-edit {
    background: #81c784;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
  }
  .btn-edit:hover {
    transform: scale(1.05);
    background: #66bb6a;
  }

  /* Tombol Hapus */
  .btn-delete {
    background: #e57373;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
  }
  .btn-delete:hover {
    transform: scale(1.05);
    background: #ef5350;
  }

  /* Modal Header */
  .modal-header {
    background: #8d6e63 !important; /* coklat solid */
    color: #fff;
  }

  /* Tabel */
  thead {
    background:#fff9c4 !important; /* kuning muda */
  }
  tbody tr:hover {
    background: #fffde7;
    transition: 0.3s;
  }
</style>
</head>
<body>

<nav class="navbar">
  <span class="navbar-brand">Miwoo's Caffe Kategori</span>
  <div class="ms-auto nav-links">
    <a class="nav-link" href="beranda.php">Menu</a>
    <a class="nav-link" href="kategori.php">Kategori</a>
    <a class="nav-link" href="pesanan.php">Pesanan</a>
    <a class="nav-link" href="logout.php">Logout</a>
  </div>
</nav>

<div class="container-fluid py-4">
  <!-- Tombol Tambah -->
  <div class="d-flex justify-content-end mb-3">
    <button class="btn-shin" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Kategori</button>
  </div>

  <!-- Tabel Kategori -->
  <div class="card-shin">
    <div class="table-responsive">
      <table class="table text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $koneksi->query("SELECT * FROM tbl_kategori ORDER BY kategori ASC");
          $no = 1;
          while($row = $result->fetch_assoc()){
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>
              <a href="#" class="btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</a>
              <a href="kategori.php?hapus=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
            </td>
          </tr>

          <!-- Modal Edit -->
          <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Kategori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <form method="POST">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <div class="mb-2">
                      <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($row['kategori']) ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn-shin w-100">Simpan</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Kategori Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST">
          <div class="mb-2">
            <input type="text" name="kategori" class="form-control" placeholder="Nama Kategori" required>
          </div>
          <button type="submit" name="tambah" class="btn-shin w-100">Tambah</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
