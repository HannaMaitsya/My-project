<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Pastikan folder uploads ada
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Tambah menu
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    // Upload gambar
    $img_name = $_FILES['img']['name'];
    $tmp = $_FILES['img']['tmp_name'];

    if ($img_name != "") {
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $new_name = uniqid("menu_") . "." . $ext;
        move_uploaded_file($tmp, $upload_dir . $new_name);

        $sql = "INSERT INTO tbl_menu (nama, harga, img, kategori)
                VALUES ('$nama','$harga','$new_name','$kategori')";
        $koneksi->query($sql);
    }

    header("Location: beranda.php");
}

// Update menu
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    // Ambil data menu lama
    $result = $koneksi->query("SELECT img FROM tbl_menu WHERE id=$id");
    $row = $result->fetch_assoc();

    // Cek apakah ada gambar baru diupload
    if ($_FILES['img']['name'] != "") {
        $img = $_FILES['img']['name'];
        $tmp = $_FILES['img']['tmp_name'];
        $ext = pathinfo($img, PATHINFO_EXTENSION);
        $new_name = uniqid("menu_") . "." . $ext;
        move_uploaded_file($tmp, $upload_dir . $new_name);
        $img = $new_name;
    } else {
        $img = $row['img']; // pakai foto lama
    }

    $sql = "UPDATE tbl_menu
            SET nama='$nama', harga='$harga', img='$img', kategori='$kategori'
            WHERE id=$id";

    if ($koneksi->query($sql)) {
        header("Location: beranda.php");
    } else {
        echo "Error: " . $koneksi->error;
    }
}

// Hapus menu
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Hapus gambar dari folder uploads
    $result = $koneksi->query("SELECT img FROM tbl_menu WHERE id=$id");
    $row = $result->fetch_assoc();
    if ($row['img'] && file_exists($upload_dir . $row['img'])) {
        unlink($upload_dir . $row['img']);
    }

    $sql = "DELETE FROM tbl_menu WHERE id=$id";
    $koneksi->query($sql);

    header("Location: beranda.php");
}
?>
