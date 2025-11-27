<?php
// ================== Database Connection ==================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tugas";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// ================== Handle AJAX request (get occupied tables) ==================
if (isset($_GET['get_tables'])) {
    $occupied = [];
    $result = $koneksi->query("SELECT no_meja FROM tbl_pengguna");
    while ($row = $result->fetch_assoc()) {
        $occupied[] = (int)$row['no_meja'];
    }
    header('Content-Type: application/json');
    echo json_encode($occupied);
    exit;
}

// ================== Handle form submission ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkin'])) {
    $nama = trim($_POST['nama']);
    $no_meja = intval($_POST['no_meja']);

    if (!empty($nama) && $no_meja > 0) {
        $nama_safe = $koneksi->real_escape_string($nama);

        $sql = "INSERT INTO tbl_pengguna (nama, no_meja) VALUES ('$nama_safe', $no_meja)";
        if ($koneksi->query($sql) === TRUE) {
            header("Location: pengguna.php?nama=" . urlencode($nama_safe) . "&meja=" . $no_meja);
            exit;
        } else {
            $error = "❌ Gagal check-in: " . $koneksi->error;
        }
    } else {
        $error = "⚠️ Harap isi nama dan pilih nomor meja.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Check-in - Miwoo's Caffe</title>
<style>
  body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: url("img/mj.gif") no-repeat center center fixed;
    background-size: cover;
    display:flex;
    justify-content:center;
    align-items: center;
    height: 100vh;
  }
  .container {
    background: #fff8e1;
    border-radius: 22px;
    padding: 40px 45px;
    box-shadow: 0 12px 28px rgba(93,64,55,0.25);
    text-align: center;
    width: 420px;
    animation: fadeIn 0.8s ease;
  }
  .logo {
    font-size: 30px;
    font-weight: 800;
    color: #5d4037;
    margin-bottom: 10px;
    text-shadow: 2px 2px 5px rgba(109,76,65,0.25);
  }
  h2 {
    color: #8d6e63;
    margin-bottom: 25px;
    font-size: 18px;
    font-weight: 600;
  }
.input-group {
  position: relative;
  margin: 14px auto;
  width: 85%;           /* semua input pakai ukuran sama */
  max-width: 400px;     /* biar gak terlalu lebar di layar besar */
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #8d6e63;
  font-size: 16px;
}

.input-group input,
.input-group select {
  width: 100%;          /* penuh sesuai kotak parent */
  padding: 12px 12px 12px 40px; /* ruang buat icon */
  border-radius: 10px;
  border: 2px solid #ffd699;
  outline: none;
  font-size: 15px;
  background: #fffdf7;
  color: #5d4037;
  display: block;
  box-sizing: border-box; /* biar width stabil */
}

.input-group input::placeholder {
  color: #a1887f;
  font-style: italic;
}


  button {
    background: linear-gradient(135deg, #ffca28, #ffb74d);
    color: #4e342e;
    font-weight: bold;
    padding: 14px;
    border: none;
    border-radius: 12px;
    margin-top: 18px;
    width: 100%;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
    box-shadow: 0 4px 12px rgba(255, 202, 40, 0.45);
  }
  button:hover {
    background: linear-gradient(135deg, #ffc107, #ffa726);
    transform: scale(1.05);
  }
  .error-msg {
    background: #fff3e0;
    color: #d84315;
    padding: 10px;
    border-radius: 12px;
    margin-bottom: 15px;
    font-size: 14px;
    animation: shake 0.4s;
  }
  @keyframes fadeIn {
    from {opacity:0; transform: scale(0.9);}
    to {opacity:1; transform: scale(1);}
  }
  @keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0); }
  }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
  <div class="logo">
   Miwoo's Caffe
  </div>
  <h2>Customer Check-in</h2>

  <?php if (!empty($error)) echo "<div class='error-msg'>$error</div>"; ?>

  <form method="POST" onsubmit="return validateForm()">
    <div class="input-group">
      <i class="fa fa-user"></i>
      <input type="text" name="nama" id="nama" placeholder="Masukkan Nama Anda" required>
    </div>
    <div class="input-group">
      <i class="fa fa-chair"></i>
      <select name="no_meja" id="no_meja" required>
        <option value="">Pilih Nomor Meja</option>
      </select>
    </div>
    <button type="submit" name="checkin">Check-in</button>
  </form>
</div>

<script>
// Validasi nama
function validateForm() {
  const nama = document.getElementById("nama").value.trim();
  if (nama === "") {
    alert("⚠️ Harap isi nama terlebih dahulu!");
    return false;
  }
  return true;
}

// Isi nomor meja 1–50 dan disable yang sudah dipakai
async function loadTables() {
  const response = await fetch("meja.php?get_tables=1"); 
  const occupied = await response.json();
  
  const select = document.getElementById("no_meja");
  select.innerHTML = '<option value="">Pilih Nomor Meja</option>';
  
  for (let i = 1; i <= 50; i++) {
    const option = document.createElement("option");
    option.value = i;
    option.textContent = "Meja " + i;
    if (occupied.includes(i)) {
      option.disabled = true;
      option.textContent += " (Terpakai)";
    }
    select.appendChild(option);
  }
}

window.onload = loadTables;
</script>
</body>
</html>
