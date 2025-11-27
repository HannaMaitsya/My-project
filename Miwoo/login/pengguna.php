<?php
include 'koneksi.php';

// Ambil kategori unik dari tbl_menu
$kategori_result = $koneksi->query("SELECT DISTINCT kategori FROM tbl_menu WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori ASC");
$categories = [];
if ($kategori_result && $kategori_result->num_rows > 0) {
    while ($rk = $kategori_result->fetch_assoc()) {
        $categories[] = $rk['kategori'];
    }
} else {
    // fallback default kategori
    $categories = ['Makanan', 'Minuman', 'Snack'];
}

// Ambil data produk
$selected_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
if ($selected_kategori) {
    $stmt = $koneksi->prepare("SELECT * FROM tbl_menu WHERE kategori = ? ORDER BY id DESC");
    $stmt->bind_param("s", $selected_kategori);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $koneksi->query("SELECT * FROM tbl_menu ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Miwoo's Caffe</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body{margin:0;font-family:"Poppins",sans-serif;background:#FFF8F0;color:#3E2723}
    .container{max-width:1200px;margin:auto;padding:0 20px}

    /* Navbar */
    nav{background:#5D4037;color:#fff;position:sticky;top:0;z-index:100}
    .navbar{display:flex;justify-content:space-between;align-items:center;height:70px;padding:0 20px}
    .logo{font-weight:700;font-size:22px;color:#FFCC80;cursor:pointer}

    .search-bar{flex:1;max-width:500px;margin:0 30px;position:relative}
    .search-bar input{width:100%;padding:12px 20px 12px 45px;border-radius:30px;border:1px solid #D7CCC8;font-size:14px;outline:none}
    .search-bar::before{content:"🔍";position:absolute;left:15px;top:50%;transform:translateY(-50%);font-size:16px;color:#8D6E63}

    .kategori-select{background:#D7CCC8;border-radius:6px;padding:8px 12px;font-size:14px;color:#3E2723;border:none;cursor:pointer}
    .kategori-select:focus{outline:none;border:1px solid #FFB74D}

    .cart-icon{position:relative;width:42px;height:42px;background:#D7CCC8;border-radius:50%;display:flex;justify-content:center;align-items:center;font-size:22px;cursor:pointer;transition:.3s}
    .cart-icon:hover{background:#FFB74D;color:#fff}
    .cart-count{position:absolute;top:-6px;right:-6px;background:#FF7043;color:#fff;font-size:12px;font-weight:bold;padding:2px 6px;border-radius:50%}

    /* Produk */
    .produk{margin:50px auto}
    .produk h2{text-align:center;margin-bottom:30px;font-size:26px;font-weight:700;color:#4E342E}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:25px}
    .card{background:#fff;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08);overflow:hidden;position:relative;transition:.3s}
    .card:hover{transform:translateY(-4px);box-shadow:0 5px 12px rgba(0,0,0,0.15)}
    .card img{width:100%;height:170px;object-fit:cover}
    .card-body{padding:15px}
    .card-body h3{font-size:16px;font-weight:600;margin:5px 0}
    .satuan{font-size:13px;color:#8D6E63;margin-bottom:6px}
    .harga{font-size:17px;font-weight:700;color:#5D4037}
    .add-cart{position:absolute;bottom:15px;right:15px;width:38px;height:38px;background:#FF7043;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;cursor:pointer;transition:.3s}
    .add-cart:hover{background:#F4511E}
    .new-label{position:absolute;top:10px;left:10px;background:#FFB74D;color:#fff;font-size:12px;font-weight:bold;padding:4px 8px;border-radius:6px}

    /* Sidebar keranjang */
    .cart-sidebar{position:fixed;top:0;right:-420px;width:360px;height:100%;background:#fff;box-shadow:-2px 0 10px rgba(0,0,0,0.1);transition:right .4s ease;z-index:200;display:flex;flex-direction:column}
    .cart-sidebar.active{right:0}
    .cart-header{padding:16px;font-size:18px;font-weight:700;background:#5D4037;color:#fff;display:flex;justify-content:space-between;align-items:center}
    .cart-header button{background:none;border:none;color:#fff;font-size:20px;cursor:pointer}
    .cart-items{flex:1;overflow-y:auto;padding:15px}
    .cart-item{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;font-size:14px}
    .cart-item-left{display:flex;align-items:center;gap:10px;max-width:180px}
    .cart-item img{width:50px;height:50px;object-fit:cover;border-radius:6px}
    .cart-item .name{font-weight:600}
    .cart-item .price{font-size:13px;color:#8D6E63}
    .cart-item-controls{display:flex;align-items:center;gap:6px}
    .cart-item-controls button{background:#FFCC80;border:none;padding:3px 7px;border-radius:4px;cursor:pointer}
    .cart-footer{padding:15px;border-top:1px solid #eee}
    .cart-footer button{width:100%;padding:12px;border:none;background:#FF7043;color:#fff;font-weight:600;border-radius:8px;cursor:pointer;transition:.3s}
    .cart-footer button:hover{background:#F4511E}

    @media(max-width:900px){
      .search-bar{display:none}
      .navbar{flex-wrap:wrap;height:auto;padding:10px 20px}
      .kategori-select{margin-top:8px;width:100%}
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="container navbar">
      <div class="logo" onclick="window.location.href='pengguna.php'">Miwoo's Caffe</div>

      <div class="search-bar">
        <input type="text" id="search-input" placeholder="Cari menu, kue, dessert...">
      </div>

      <select id="kategori-select" class="kategori-select" onchange="filterByKategori()">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $kat): ?>
          <option value="<?php echo htmlspecialchars($kat); ?>" <?php echo ($selected_kategori === $kat) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($kat); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="cart-icon" id="cart-btn" title="Keranjang">
        🛒 <span class="cart-count" id="cart-count">0</span>
      </div>
    </div>
  </nav>

  <!-- Produk -->
  <section class="produk container">
    <div class="grid" id="produk-list">
      <?php while ($row = $result->fetch_assoc()) : 
        $id = (int)$row['id'];
        $nama = $row['nama'];
        $harga = (int)$row['harga'];
        $img = trim($row['img']) ? $row['img'] : 'placeholder.png';
      ?>
        <div class="card" data-id="<?php echo $id; ?>" data-name="<?php echo htmlspecialchars($nama); ?>" data-price="<?php echo $harga; ?>" data-img="<?php echo htmlspecialchars($img); ?>">
          <?php if (rand(0,1)) : ?><div class="new-label">NEW!</div><?php endif; ?>
          <img src="uploads/<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($nama); ?>">
          <div class="card-body">
            <h3><?php echo htmlspecialchars($nama); ?></h3>
            <div class="satuan">1 pcs</div>
            <div class="harga">Rp <?php echo number_format($harga, 0, ',', '.'); ?></div>
          </div>
          <div class="add-cart" title="Tambah ke keranjang">+</div>
        </div>
      <?php endwhile; ?>
    </div>
    <p id="not-found" style="display:none;text-align:center;font-weight:bold;color:#F4511E;margin-top:20px;">Barang tidak ada</p>
  </section>

  <!-- Sidebar Keranjang -->
  <div class="cart-sidebar" id="cart-sidebar">
    <div class="cart-header">
      Keranjang Belanja
      <button onclick="toggleCart()">&times;</button>
    </div>
    <div class="cart-items" id="cart-items"></div>
    <div class="cart-footer">
      <div style="margin-bottom:10px;font-weight:bold;font-size:16px;">Total: <span id="cart-total">Rp 0</span></div>
      <button onclick="lanjutPesanan()">Lanjut ke Pesanan</button>
    </div>
  </div>

  <script>
    // --- STATE ---
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    // --- ELEMENTS ---
    const cartCountEl = document.getElementById('cart-count');
    const cartSidebar = document.getElementById('cart-sidebar');
    const cartBtn = document.getElementById('cart-btn');
    const cartItemsEl = document.getElementById('cart-items');
    const cartTotalEl = document.getElementById('cart-total');
    const produkList = document.getElementById('produk-list');
    const searchInput = document.getElementById('search-input');
    const notFoundEl = document.getElementById('not-found');
    const kategoriSelect = document.getElementById('kategori-select');

    // --- TOGGLE SIDEBAR ---
    function toggleCart() {
      cartSidebar.classList.toggle('active');
    }
    cartBtn.addEventListener('click', toggleCart);

    // --- ADD TO CART ---
    produkList.querySelectorAll('.card').forEach(card => {
      const addBtn = card.querySelector('.add-cart');
      addBtn.addEventListener('click', () => {
        const id = parseInt(card.dataset.id);
        const name = card.dataset.name;
        const price = parseInt(card.dataset.price) || 0;
        const img = card.dataset.img || 'placeholder.png';

        let existing = cart.find(item => item.id === id);
        if (existing) {
          existing.qty++;
        } else {
          cart.push({ id, name, price, img, qty: 1 });
        }
        saveAndRender();
      });
    });

    // --- UPDATE CART UI ---
    function updateCart() {
      cartItemsEl.innerHTML = '';
      let total = 0;
      let count = 0;

      cart.forEach((item, index) => {
        total += item.price * item.qty;
        count += item.qty;

        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
          <div class="cart-item-left">
            <img src="uploads/${escapeHtml(item.img)}" alt="${escapeHtml(item.name)}">
            <div>
              <div class="name">${escapeHtml(item.name)}</div>
              <div class="price">Rp ${item.price.toLocaleString()}</div>
            </div>
          </div>
          <div class="cart-item-controls">
            <button onclick="changeQty(${index}, -1)">-</button>
            <span>x${item.qty}</span>
            <button onclick="changeQty(${index}, 1)">+</button>
          </div>
          <div style="min-width:70px;text-align:right;">Rp ${(item.price * item.qty).toLocaleString()}</div>
        `;
        cartItemsEl.appendChild(div);
      });

      cartCountEl.textContent = count;
      cartTotalEl.textContent = 'Rp ' + total.toLocaleString();
    }

    // --- CHANGE QTY ---
    function changeQty(index, delta) {
      if (!cart[index]) return;
      cart[index].qty += delta;
      if (cart[index].qty <= 0) cart.splice(index, 1);
      saveAndRender();
    }
    window.changeQty = changeQty;

    // --- SAVE ---
    function saveAndRender() {
      localStorage.setItem('cart', JSON.stringify(cart));
      updateCart();
    }

    // --- SEARCH ---
    searchInput.addEventListener('input', () => {
      const keyword = searchInput.value.trim().toLowerCase();
      let found = false;
      document.querySelectorAll('#produk-list .card').forEach(card => {
        const name = card.dataset.name.toLowerCase();
        if (name.includes(keyword)) {
          card.style.display = 'block';
          found = true;
        } else {
          card.style.display = 'none';
        }
      });
      notFoundEl.style.display = found ? 'none' : 'block';
    });

    // --- FILTER KATEGORI ---
    function filterByKategori() {
      const kategori = kategoriSelect.value;
      let url = 'pengguna.php';
      if (kategori) url += '?kategori=' + encodeURIComponent(kategori);
      window.location.href = url;
    }
    window.filterByKategori = filterByKategori;

    // --- LANJUT PESANAN ---
    function lanjutPesanan() {
      localStorage.setItem('cart', JSON.stringify(cart));
      window.location.href = 'pay.php';
    }
    window.lanjutPesanan = lanjutPesanan;

    // --- ESCAPE HTML ---
    function escapeHtml(str) {
      if (!str) return '';
      return str.replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
    }

    // initial render
    updateCart();
  </script>
</body>
</html>
