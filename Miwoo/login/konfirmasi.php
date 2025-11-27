<?php
session_start();
include 'koneksi_login.php';

if (!isset($_GET['id'])) die("Pesanan tidak ditemukan.");
$id_pesanan = intval($_GET['id']);

// update status jika sudah bayar
if (isset($_POST['update_status'])) {
    $tgl_bayar = date("Y-m-d H:i:s");
    $conn->query("UPDATE tbl_pesanan SET status='Selesai', tgl_pembayaran='$tgl_bayar' WHERE id='$id_pesanan'");
}

// ambil data pesanan
$res = $conn->query("SELECT * FROM tbl_pesanan WHERE id='$id_pesanan'");
if ($res->num_rows == 0) die("Pesanan tidak ada.");
$order = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Pesanan</title>
  <style>
    body { font-family: Arial, sans-serif; background:#FFF8F0; display:flex; align-items:center; justify-content:center; height:100vh; }
    .card { background:#fff; padding:20px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); max-width:420px; width:100%; text-align:center; }
    h2 { color:#4E342E; }
    .status { font-weight:bold; margin:10px 0; color:#D2691E; }
    .qris img { max-width:200px; margin:10px auto; display:block; }
    .btn { margin-top:15px; padding:10px 15px; border:none; border-radius:10px; font-weight:bold; cursor:pointer; }
    .btn-back { background:#8D6E63; color:#fff; }
    .btn-pay { background:#D2691E; color:#fff; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Detail Pesanan</h2>
    <p><strong>Pesanan:</strong> <?= htmlspecialchars($order['pesanan']); ?></p>
    <p><strong>Total:</strong> Rp <?= number_format($order['jumlah_harga'],0,',','.'); ?></p>
    <p><strong>Tanggal Pesan:</strong> <?= $order['tgl_pemesanan']; ?></p>
    <p class="status">Status: <?= $order['status']; ?></p>

    <?php if($order['status'] == "Menunggu Pembayaran QRIS"): ?>
      <div class="qris">
        <p>Scan untuk bayar:</p>
        <img src="qris.png" alt="QRIS">
      </div>
      <form method="POST">
        <button type="submit" name="update_status" class="btn btn-pay">Sudah Bayar ✅</button>
      </form>
    <?php elseif($order['status'] == "Menunggu Pembayaran"): ?>
      <p>Silakan lakukan pembayaran di kasir.</p>
      <form method="POST">
        <button type="submit" name="update_status" class="btn btn-pay">Konfirmasi Sudah Bayar ✅</button>
      </form>
    <?php elseif($order['status'] == "Selesai"): ?>
      <p>✅ Pesanan sudah dibayar. Terima kasih!</p>
    <?php endif; ?>

    <button class="btn btn-back" onclick="window.location.href='beranda.php'">Kembali ke Menu</button>
  </div>
</body>
</html>
