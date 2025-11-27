<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

// Ganti dengan detail koneksi database Anda
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_tugas";

// Buat koneksi
$mysqli = new mysqli($servername, $username, $password, $dbname);
if ($mysqli->connect_errno) {
    die("Gagal koneksi database: " . $mysqli->connect_error);
}

// Ambil ID pesanan dari URL
$order_id = $_GET['id'] ?? null;

$orderData = null;
$pesanan_array = [];
$total_pembayaran = 0;

if ($order_id) {
    $stmt = $mysqli->prepare("SELECT pesanan, jumlah_harga, tgl_pemesanan, tgl_pembayaran FROM tbl_pesanan WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $orderData = $result->fetch_assoc();
        
        if (!empty($orderData['pesanan'])) {
            $pesanan_array = explode(', ', $orderData['pesanan']);
        }
        
        $total_pembayaran = (float) $orderData['jumlah_harga'];
    }
    $stmt->close();
}

$mysqli->close();

// Hitung tambahan biaya
$ppn = $total_pembayaran * 0.03;   // 3% dari harga barang
$biaya_lainnya = $total_pembayaran * 0.02; // 2% dari harga barang
$grand_total = $total_pembayaran + $ppn + $biaya_lainnya;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }

        /* ✨ Cute soft fade */
        .receipt-container {
            width: 375px;
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 20px;
            animation: fadeSoft .7s ease;
        }
        @keyframes fadeSoft {
            from {opacity:0; transform:scale(0.97);}
            to {opacity:1; transform:scale(1);}
        }

        .payment-method {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            animation: softGlow 3s ease-in-out infinite alternate;
        }
        @keyframes softGlow {
            from {box-shadow: 0 0 0px rgba(255,182,193,0.0);}
            to {box-shadow: 0 0 8px rgba(255,182,193,0.3);}
        }
        
        .card {
            background-color: #f8f8f8;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: left;
        }
        
        .card h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .item-list, .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .item-list li, .summary-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 16px;
            opacity: 0;
            animation: popSoft .6s forwards;
        }
        .item-list li:nth-child(1){animation-delay:.2s;}
        .item-list li:nth-child(2){animation-delay:.4s;}
        .item-list li:nth-child(3){animation-delay:.6s;}
        .item-list li:nth-child(4){animation-delay:.8s;}
        @keyframes popSoft {
            from {opacity:0; transform:translateY(6px);}
            to {opacity:1; transform:translateY(0);}
        }

        .summary-list li:last-child {
            font-size: 18px;
            font-weight: 700;
            margin-top: 15px;
            border-top: 1px dashed #ddd;
            padding-top: 15px;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-top: 20px;
        }

        .order-id {
            font-weight: 600;
            font-size: 16px;
            margin-top: 10px;
        }

        /* Tombol */
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 24px;
            background: #2e7d32;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: #256628;
            transform: translateY(-2px) scale(1.03);
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(46,125,50,0.3);
        }

        .btn-secondary {
            background: #1976d2;
        }
        .btn-secondary:hover {
            background: #0d47a1;
        }
    </style>
</head>
<body>

    <div class="receipt-container" id="receipt">
        <?php if ($orderData): ?>
            <div class="payment-method">
                <span>Tunai</span>
                <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
            </div>

            <div class="card">
                <h2>Pesanan</h2>
                <ul class="item-list">
                    <?php 
                    foreach ($pesanan_array as $item) {
                        $parts = explode(' (x', $item);
                        $item_name = trim($parts[0]);
                        $item_qty = str_replace(')', '', $parts[1] ?? '1');
                        echo '<li><span>' . htmlspecialchars($item_name) . '</span><span>' . htmlspecialchars($item_qty) . '</span></li>';
                    }
                    ?>
                </ul>
            </div>

            <div class="card">
                <h2>Detail Pembayaran</h2>
                <ul class="summary-list">
                    <li>
                        <span>Harga</span>
                        <span>Rp <?php echo number_format($total_pembayaran, 0, ',', '.'); ?></span>
                    </li>
                    <li>
                        <span>PPN (3%)</span>
                        <span>Rp <?php echo number_format($ppn, 0, ',', '.'); ?></span>
                    </li>
                    <li>
                        <span>Biaya layanan & lainnya (2%)</span>
                        <span>Rp <?php echo number_format($biaya_lainnya, 0, ',', '.'); ?></span>
                    </li>
                    <li>
                        <span>Total pembayaran</span>
                        <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                    </li>
                </ul>
            </div>

            <div class="footer">
                <div class="order-id">F-<?php echo htmlspecialchars($order_id); ?></div>
                <span>Hari ini, <?php echo date('H:i', strtotime($orderData['tgl_pemesanan'])); ?></span>
            </div>

            <div style="text-align:center;">
                <a href="pilihan.php" class="btn">← Kembali</a>
                <button onclick="downloadStruk()" class="btn btn-secondary">⬇ Download Struk</button>
            </div>

        <?php else: ?>
            <div class="payment-method">
                <span>Error</span>
                <span>Pesanan tidak ditemukan.</span>
            </div>
            <div style="text-align:center;">
                <a href="pilihan.php" class="btn">← Kembali</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function downloadStruk() {
            window.print(); // buka dialog print untuk simpan PDF
        }
    </script>

</body>
</html>
