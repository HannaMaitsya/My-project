<?php
// pay.php

session_start();
header('Content-Type: text/html; charset=utf-8');

// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "db_tugas");
if ($mysqli->connect_errno) {
    die("Gagal koneksi database: " . $mysqli->connect_error);
}

// Jika ada request POST (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    header('Content-Type: application/json');

    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
        exit;
    }

    $cart = $data['cart'] ?? null;
    $table_number = $data['table_number'] ?? null;
    $payment_method = $data['payment_method'] ?? null;
    $customer_name = $data['customer_name'] ?? null;
    $no_meja = $data['no_meja'] ?? null;

    if (empty($cart) || empty($table_number) || empty($payment_method) || empty($customer_name) || empty($no_meja)) {
        echo json_encode(['status' => 'error', 'message' => 'Data pesanan tidak lengkap']);
        exit;
    }

    if (!preg_match('/^\d+$/', $no_meja) || $no_meja < 1 || $no_meja > 20) {
        echo json_encode(['status' => 'error', 'message' => 'Nomor meja harus angka 1-20']);
        exit;
    }

    // Hitung total harga
    $total_harga = 0;
    $pesanan_detail = [];
    foreach ($cart as $item) {
        if (isset($item['price']) && isset($item['qty'])) {
            $total_harga += $item['price'] * $item['qty'];
            $pesanan_detail[] = $item['name'] . ' (x' . $item['qty'] . ')';
        }
    }
    $pesanan_string = implode(', ', $pesanan_detail);

    // Simpan ke database
    $query = "INSERT INTO tbl_pesanan (id_pengguna, pesanan, jumlah_harga, tgl_pemesanan, status, nama, no_meja) 
              VALUES (?, ?, ?, NOW(), ?, ?, ?)";
    $stmt = $mysqli->prepare($query);

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query: ' . $mysqli->error]);
        exit;
    }

    $status_default = 'Menunggu Pembayaran';
    $id_pengguna = $table_number; // sementara isi id_pengguna dengan nomor meja
    $stmt->bind_param("issssi", $id_pengguna, $pesanan_string, $total_harga, $status_default, $customer_name, $no_meja);

    if ($stmt->execute()) {
        $last_order_id = $stmt->insert_id;
        $_SESSION['last_order_id'] = $last_order_id;

        echo json_encode([
            'status' => 'success',
            'message' => 'Pesanan Anda telah diterima. Silakan lanjutkan ke pembayaran di kasir.',
            'redirect' => 'paykasir.php?id=' . $last_order_id
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan pesanan: ' . $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Konfirmasi Pesanan</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        body { font-family: "Poppins", sans-serif; background-color: #FFF8F0; color: #4E342E; min-height: 100vh; margin: 0; padding: 40px 20px; display: flex; flex-direction: column; align-items: center; text-align: center; }
        h1 { color: #5D4037; margin-bottom: 20px; font-weight: 700; animation: fadeInDown 0.6s ease-out; }
        .container { background: #FFFAF0; border-radius: 15px; box-shadow: 0 6px 15px rgba(193, 175, 160, 0.3); max-width: 480px; width: 100%; padding: 30px 35px; text-align: left; color: #5D4037; animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.03); } 100% { transform: scale(1); } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); } 20%, 40%, 60%, 80% { transform: translateX(5px); } }
        .order-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 16px; animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .order-item .name { font-weight: 500; flex: 1; }
        .order-item .qty { width: 30px; text-align: center; color: #6D4C41; }
        .order-item .price { width: 100px; text-align: right; font-weight: 600; color: #5D4037; }
        #total { font-size: 18px; font-weight: 700; text-align: right; margin-top: 10px; border-top: 2px solid #D7CCC8; padding-top: 12px; color: #4E342E; }
        form { display: flex; flex-direction: column; gap: 18px; font-weight: 600; }
        label { font-weight: 600; margin-bottom: 5px; color: #6D4C41; display: block; }
        input[type="text"], input[type="number"], select { padding: 8px 12px; border-radius: 8px; border: 1.5px solid #D7CCC8; font-size: 15px; outline: none; width: 100%; transition: border-color 0.3s ease; }
        input:focus, select:focus { border-color: #FFB74D; }
        .payment-methods { display: flex; gap: 40px; align-items: center; margin-top: 6px; }
        .payment-methods label { font-weight: 500; cursor: pointer; }
        input[type="radio"] { margin-right: 8px; }
        .buttons { display: flex; justify-content: space-between; margin-top: 28px; }
        button { padding: 10px 30px; border: none; border-radius: 25px; font-weight: 700; font-size: 15px; cursor: pointer; color: #fff; min-width: 130px; transition: transform 0.2s, background-color 0.3s; }
        button:hover { transform: scale(1.05); }
        #back-btn { background-color: #9C8C7B; }
        #back-btn:hover { background-color: #8D7B69; }
        #order-btn { background-color: #FF7043; animation: pulse 2s infinite; }
        #order-btn:hover { animation: none; background-color: #FF5722; }
        #message { margin-top: 20px; font-weight: 600; text-align: center; font-size: 15px; }
        #message.success { color: #388E3C; animation: fadeInUp 0.5s ease-out; }
        #message.error { color: #D32F2F; animation: shake 0.5s; }
    </style>
</head>
<body>

<audio id="success-sound" src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" preload="auto"></audio>

<h1>Konfirmasi Pesanan</h1>
<div class="container">
    <section id="order-summary">
        <h2>Ringkasan Pesanan</h2>
        <div id="items-list"></div>
        <div id="total">Total: Rp 0</div>
    </section>

    <form id="payment-form">
        <div>
            <label for="customer-name">Nama Pemesan</label>
            <input type="text" id="customer-name" name="customer_name" placeholder="Masukkan nama Anda" required />
        </div>

        <div>
            <label for="table-number">Nomor Meja (1-20)</label>
            <input type="number" id="table-number" name="table_number" min="1" max="20" required />
        </div>

        <div>
            <label>Metode Pembayaran</label>
            <div class="payment-methods">
                <label>
                    <input type="radio" name="payment_method" value="Bayar di Kasir" required /> Bayar di Kasir
                </label>
            </div>
        </div>

        <div class="buttons">
            <button type="button" id="back-btn">Kembali ke Menu</button>
            <button type="submit" id="order-btn">Pesan Sekarang</button>
        </div>
    </form>

    <div id="message"></div>
</div>

<script>
    const itemsListEl = document.getElementById('items-list');
    const totalEl = document.getElementById('total');
    const form = document.getElementById('payment-form');
    const backBtn = document.getElementById('back-btn');
    const messageEl = document.getElementById('message');
    const successSound = document.getElementById('success-sound');
    const orderBtn = document.getElementById('order-btn');

    let cart = [];
    try {
        const cartStr = localStorage.getItem('cart');
        if (cartStr) { cart = JSON.parse(cartStr); }
    } catch(e) { console.error("Gagal parsing cart:", e); }

    function renderOrderSummary() {
        itemsListEl.innerHTML = '';
        if (!cart.length) {
            itemsListEl.innerHTML = '<p style="color:#A1887F; font-style: italic;">Keranjang kosong.</p>';
            totalEl.textContent = 'Total: Rp 0';
            return;
        }
        let total = 0;
        cart.forEach(item => {
            const itemTotal = item.price * item.qty;
            total += itemTotal;
            const div = document.createElement('div');
            div.classList.add('order-item');
            div.innerHTML = `
                <div class="name">${item.name}</div>
                <div class="qty">x${item.qty}</div>
                <div class="price">Rp ${itemTotal.toLocaleString('id-ID')}</div>
            `;
            itemsListEl.appendChild(div);
        });
        totalEl.textContent = `Total: Rp ${total.toLocaleString('id-ID')}`;
    }
    renderOrderSummary();

    backBtn.addEventListener('click', () => { window.location.href = 'pengguna.php'; });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        messageEl.textContent = '';
        messageEl.className = '';

        if (!cart.length) {
            messageEl.textContent = 'Keranjang kosong.';
            messageEl.className = 'error';
            return;
        }

        const tableNumber = form.table_number.value.trim();
        const paymentMethod = form.payment_method.value;
        const customerName = form.customer_name.value.trim();

        // Validasi client-side
        if (customerName.length < 2) {
            messageEl.textContent = 'Nama harus diisi minimal 2 karakter.';
            messageEl.className = 'error';
            return;
        }
        if (tableNumber < 1 || tableNumber > 20) {
            messageEl.textContent = 'Nomor meja harus antara 1-20.';
            messageEl.className = 'error';
            return;
        }

        const data = { 
            cart, 
            table_number: tableNumber, 
            payment_method: paymentMethod,
            customer_name: customerName,
            no_meja: tableNumber // otomatis isi sama dengan table_number
        };

        try {
            orderBtn.disabled = true;
            orderBtn.textContent = "Memproses...";

            const response = await fetch('pay.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            console.log("Respon server:", result);

            if (result.status === 'success') {
                messageEl.textContent = result.message;
                messageEl.className = 'success';
                localStorage.removeItem('cart');
                successSound.play();
                setTimeout(() => {
                    window.location.href = result.redirect || 'paykasir.php';
                }, 1500);
            } else {
                messageEl.textContent = result.message;
                messageEl.className = 'error';
            }
        } catch (error) {
            console.error('Error:', error);
            messageEl.textContent = 'Gagal menghubungi server.';
            messageEl.className = 'error';
        } finally {
            orderBtn.disabled = false;
            orderBtn.textContent = "Pesan Sekarang";
        }
    });
</script>

</body>
</html>
