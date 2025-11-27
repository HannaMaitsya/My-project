<?php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);

$meja   = $data['meja'] ?? '';
$metode = $data['metode'] ?? '';
$cart   = $data['cart'] ?? [];

if(empty($cart)){
    echo json_encode(["success" => false, "message" => "Keranjang kosong"]);
    exit;
}

// Simpan ke tabel pesanan
$stmt = $koneksi->prepare("INSERT INTO tbl_pesanan (nomor_meja, metode, tanggal) VALUES (?, ?, NOW())");
$stmt->bind_param("ss", $meja, $metode);
$stmt->execute();
$id_pesanan = $stmt->insert_id;

// Simpan detail pesanan
$stmt_detail = $koneksi->prepare("INSERT INTO tbl_pesanan_detail (id_pesanan, id_menu, qty, harga) VALUES (?, ?, ?, ?)");
foreach($cart as $item){
    $id = $item['id'];
    $qty = $item['qty'];
    $harga = $item['price'];
    $stmt_detail->bind_param("iiii", $id_pesanan, $id, $qty, $harga);
    $stmt_detail->execute();
}

echo json_encode(["success" => true, "message" => "Pesanan berhasil disimpan"]);
