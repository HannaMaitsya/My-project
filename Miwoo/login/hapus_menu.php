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

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data menu dari database
    $koneksi->query("DELETE FROM tbl_menu WHERE id='$id'");

    // Kembali ke halaman beranda
    header("Location: beranda.php");
    exit;
} else {
    echo "ID tidak ditemukan!";
}
?>
