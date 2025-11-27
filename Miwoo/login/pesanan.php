<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ==== Koneksi DB ====
$koneksi = new mysqli("localhost", "root", "", "db_tugas");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// ==== Proses klaim pesanan via AJAX ====
if (isset($_POST['klaim_id'])) {
    $id = intval($_POST['klaim_id']);
    $stmt = $koneksi->prepare("UPDATE tbl_pesanan 
                               SET status = 'Selesai', tgl_pembayaran = NOW() 
                               WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }
    exit;
}

// ==== Mode Struk (jika ada parameter id) ====
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $koneksi->query("SELECT * FROM tbl_pesanan WHERE id=$id");
    $data = $res->fetch_assoc();
    if (!$data) { die("Data tidak ditemukan"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pesanan</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg, #fff7e6, #fffaf2);
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
.struk {
  background: #ffffff;
  padding: 24px 28px;
  border-radius: 18px;
  box-shadow: 0 6px 20px rgba(93,64,55,0.12);
  width: 380px;
  animation: fadeSoft .6s ease;
  border: 3px solid #ffe082;
}
h2 {
  text-align: center;
  color: #6d4c41;
  margin-bottom: 15px;
}
p { margin: 6px 0; font-size: 14px; color:#4e342e; }
.status {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 12px;
  background: #ffe082;
  color: #4e342e;
  animation: softGlow 3s ease-in-out infinite alternate;
}
.btn-back {
  display: block;
  width: 100%;
  margin-top: 18px;
  padding: 10px 0;
  text-align: center;
  background: #ffca28;
  color: #4e342e;
  border-radius: 12px;
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s;
}
.btn-back:hover {
  background: #ffb300;
  color: white;
  transform: translateY(-2px);
}
@keyframes fadeSoft {
  from {opacity:0; transform:scale(0.97);}
  to {opacity:1; transform:scale(1);}
}
@keyframes softGlow {
  from {box-shadow:0 0 0 rgba(255,193,7,0);}
  to {box-shadow:0 0 8px rgba(255,193,7,0.5);}
}
</style>
</head>
<body>
<div class="struk">
  <h2>Struk Pesanan</h2>
  <p><strong>ID Order:</strong> <?= $data['id'] ?></p>
  <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
  <p><strong>No Meja:</strong> <?= htmlspecialchars($data['no_meja']) ?></p>
  <p><strong>Pesanan:</strong> <?= htmlspecialchars($data['pesanan']) ?></p>
  <p><strong>Total Harga:</strong> Rp <?= number_format($data['jumlah_harga'],0,',','.') ?></p>
  <p><strong>Tgl Pesan:</strong> <?= $data['tgl_pemesanan'] ?></p>
  <p><strong>Tgl Bayar:</strong> <?= $data['tgl_pembayaran'] ?: '-' ?></p>
  <p><strong>Status:</strong> <span class="status"><?= $data['status'] ?></span></p>
  <a href="pesanan.php" class="btn-back">← Kembali</a>
</div>
</body>
</html>
<?php
exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pesanan - Miwoo's</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(180deg, #fff8e1, #fffdf5);
    font-family: "Poppins", sans-serif;
    color: #5d4037;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

/* Navbar */
.navbar {
  background: linear-gradient(90deg, #ffcc80, #ffe082);
  padding: 14px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 4px solid #ffb74d;
  box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}
.navbar-brand {
  font-weight: 900;
  font-size: 26px;
  color: #4e342e;
  display: flex;
  align-items: center;
  letter-spacing: 1px;
  text-shadow: 2px 2px 4px rgba(255, 183, 77, 0.6);
}
.nav-link {
  color: #4e342e !important;
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s;
  position: relative;
}
.nav-link:hover {
  color: #bf360c !important;
}
.nav-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0;
  height: 3px;
  background: #ffb300;
  transition: width 0.3s;
  border-radius: 2px;
}
.nav-link:hover::after {
  width: 100%;
}

/* Judul */
h1.page-title {
  font-size: 1.9rem;
  font-weight: 700;
  text-align: center;
  margin: 25px 0;
  color: #6d4c41;
  text-shadow: 1px 1px #ffe082;
  animation: titlePop 0.7s ease;
}
@keyframes titlePop {
  from { transform:scale(0.9); opacity:0; }
  to { transform:scale(1); opacity:1; }
}

/* Table */
.table {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  color: #4e342e;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}
.table thead {
  background-color: #ffe082;
  font-weight: bold;
  text-transform: uppercase;
  font-size: 14px;
  color: #4e342e;
}
.table tbody tr:hover {
  background-color: #fffde7;
  transform: scale(1.01);
  transition: 0.2s;
}

/* Tombol */
.btn-action {
  border-radius: 20px;
  padding: 6px 14px;
  font-size: 14px;
  font-weight: 500;
  border: none;
  transition: all .3s ease;
}
.btn-action:hover { transform: translateY(-2px) scale(1.05); }
.btn-struk { background: #ffe082; color: #6d4c41; }
.btn-struk:hover { background: #ffca28; color: white; }
.btn-klaim { background: #aed581; color: #33691e; }
.btn-klaim:hover { background: #9ccc65; color: white; }

/* Status */
.badge-status {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
}
.status-pending { background: #fff9c4; color: #827717; }
.status-proses { background: #ffe082; color: #ef6c00; }
.status-selesai { background: #c5e1a5; color: #2e7d32; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <span class="navbar-brand">Miwoo's Order List</span>
    <ul class="navbar-nav d-flex flex-row gap-4 me-2">
      <li class="nav-item"><a class="nav-link" href="beranda.php">Menu</a></li>
      <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
      <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan</a></li>
      <li class="nav-item"><a class="nav-link" href="pilihan.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="wrap container-fluid">
  <h1 class="page-title">Daftar Pesanan Pelanggan</h1>
  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Pesanan</th>
          <th>No Meja</th>
          <th>Harga</th>
          <th>Tgl Pemesanan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM tbl_pesanan ORDER BY id DESC";
        $result = $koneksi->query($sql);
        if ($result && $result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                $statusClass = "status-pending";
                if ($row['status'] == "Proses") $statusClass = "status-proses";
                if ($row['status'] == "Selesai") $statusClass = "status-selesai";
        ?>
        <tr id="row-<?= $row['id'] ?>">
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['pesanan']) ?></td>
          <td><?= htmlspecialchars($row['no_meja']) ?></td>
          <td>Rp <?= number_format($row['jumlah_harga'],0,',','.') ?></td>
          <td><?= htmlspecialchars($row['tgl_pemesanan']) ?></td>
          <td class="status-cell"><span class="badge-status <?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></span></td>
          <td>
            <button class="btn-action btn-struk lihat-struk" data-id="<?= $row['id'] ?>">Lihat Struk</button>
            <?php if ($row['status'] != "Selesai") { ?>
              <button class="btn-action btn-klaim klaim-btn" data-id="<?= $row['id'] ?>">Klaim</button>
            <?php } ?>
          </td>
        </tr>
        <?php } } else { ?>
          <tr><td colspan="8">Belum ada pesanan</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.querySelectorAll('.lihat-struk').forEach(btn => {
  btn.addEventListener('click', function() {
    let orderId = this.getAttribute('data-id');
    window.open("pesanan.php?id=" + orderId, "_blank");
  });
});

document.querySelectorAll('.klaim-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    let orderId = this.getAttribute('data-id');
    if (confirm("Apakah pesanan ini sudah selesai?")) {
      fetch("pesanan.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "klaim_id=" + encodeURIComponent(orderId)
      })
      .then(res => res.text())
      .then(data => {
        if (data.includes("success")) {
          let row = document.querySelector("#row-" + orderId + " .status-cell");
          row.innerHTML = '<span class="badge-status status-selesai">Selesai</span>';
          document.querySelector("#row-" + orderId + " .klaim-btn")?.remove();
        } else {
          alert("Gagal update status!\n" + data);
        }
      });
    }
  });
});
</script>

</body>
</html>
