<?php
session_start();
include "koneksi_login.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'");
$cek   = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['username'] = $username;
    header("Location:wlcm.html");
    exit;
} else {
    echo "Login gagal. <a href='login.php'>Coba lagi</a>";
}
?>
