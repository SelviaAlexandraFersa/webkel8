<?php
session_start();
include "config.php";

/* ============================
   FOTO PROFIL USER (NAVBAR)
============================ */
$foto_profil = "uploads/default.png";
if (isset($_SESSION['logged_in'])) {
    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT foto FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!empty($user['foto'])) {
        $foto_profil = "uploads/" . $user['foto'];
    }
}

$nama_toko = "BukuKita";

/* ============================
   DATA BUKU (SESUAI DATABASE)
============================ */
$books = [
  [
    "id_produk" => 1,
    "judul" => "Less Sensitive",
    "penulis" => "Restia Ningrum",
    "harga" => 85000,
    "gambar" => "less sensitive.jpg",
    "deskripsi" => "Buku tentang pengelolaan emosi dan kepekaan diri."
  ],
  [
    "id_produk" => 2,
    "judul" => "The Art of Stoicism",
    "penulis" => "Adora Kinara",
    "harga" => 90000,
    "gambar" => "theartofstoicism.jpg",
    "deskripsi" => "Filosofi stoic untuk kehidupan modern."
  ],
  [
    "id_produk" => 3,
    "judul" => "Is It Bad or Good Habits",
    "penulis" => "Sabrina Ara",
    "harga" => 120000,
    "gambar" => "is it bad or good habits.jpg",
    "deskripsi" => "Cara membangun kebiasaan baik yang bertahan lama."
  ],
  [
    "id_produk" => 4,
    "judul" => "Dark Psychology",
    "penulis" => "Novita WD",
    "harga" => 120000,
    "gambar" => "dark psychology.jpg",
    "deskripsi" => "Penjelasan tentang pola pikir dan manipulasi gelap."
  ],
  [
    "id_produk" => 5,
    "judul" => "Berani Berubah",
    "penulis" => "Mulasih Tary & Yazid Attafsir",
    "harga" => 60000,
    "gambar" => "beraniberubah.jpg",
    "deskripsi" => "Motivasi untuk memperbaiki kebiasaan dan hidup."
  ],
  [
    "id_produk" => 6,
    "judul" => "Slow Living",
    "penulis" => "Sabrina Ara",
    "harga" => 65000,
    "gambar" => "slowliving.jpg",
    "deskripsi" => "Gaya hidup melambat namun tetap produktif."
  ],
  [
    "id_produk" => 7,
    "judul" => "Kamu Tenang Kamu Menang",
    "penulis" => "Astrid Savitri",
    "harga" => 50000,
    "gambar" => "tenang.jpg",
    "deskripsi" => "Cara menjernihkan pikiran agar lebih tenang."
  ],
  [
    "id_produk" => 8,
    "judul" => "Tentang Luka yang Kusimpan Sendiri",
    "penulis" => "Kopiopi",
    "harga" => 85000,
    "gambar" => "luka.jpg",
    "deskripsi" => "Tentang proses penyembuhan luka batin."
  ],
  [
    "id_produk" => 9,
    "judul" => "Untuk Kamu Yang Terlalu Banyak Berpikir",
    "penulis" => "Aera Rein",
    "harga" => 80000,
    "gambar" => "berpikir.jpg",
    "deskripsi" => "Perjalanan dari overthinking menuju kedamaian."
  ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog - <?= $nama_toko ?></title>
<link rel="stylesheet" href="style.css">
<style>
.profile-nav img {
  width:40px;height:40px;border-radius:50%;
  object-fit:cover;border:2px solid #2563eb;
}
.book-grid {
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
  gap:20px;
}
.book-card {
  background:#fff;
  padding:15px;
  border-radius:12px;
  box-shadow:0 5px 20px rgba(0,0,0,.1);
  text-align:center;
}
.book-card img {
  width:100%;
  height:220px;
  object-fit:cover;
  border-radius:8px;
}
.btn {
  padding:8px 14px;
  border:none;
  border-radius:6px;
  background:#2563eb;
  color:#fff;
  cursor:pointer;
}
.harga { font-weight:bold; }
/* FOTO PROFIL */
.nav-foto{
  width:40px;
  height:40px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid #2563eb;
  cursor:pointer;
}

/* DROPDOWN PROFIL */
.profile-wrapper{
  position:relative;
  margin-left:auto;
}

.profile-dropdown{
  display:none;
  position:absolute;
  right:0;
  top:50px;
  background:#fff;
  border-radius:10px;
  box-shadow:0 8px 25px rgba(0,0,0,.15);
  min-width:180px;
  overflow:hidden;
  z-index:1000;
}

.profile-dropdown a{
  display:block;
  padding:12px 15px;
  color:#333;
  text-decoration:none;
  font-size:14px;
}
.dropdown-divider{
  height:1px;
  background:#e5e7eb;
  margin:6px 0;
}

.profile-dropdown a:hover{
  background:#f3f4f6;
}
</style>
</head>
<body>

<header>
  <div class="logo"><?= $nama_toko ?></div>
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="katalog.php">Katalog</a></li>
      <li>
        <a href="keranjang.php">
          Keranjang
          <?php
          if (!empty($_SESSION['cart'])) {
            echo ' (' . array_sum(array_column($_SESSION['cart'], 'qty')) . ')';
          }
          ?>
        </a>
      </li>

      <?php if(isset($_SESSION['logged_in'])): ?>
        <li class="profile-wrapper">
          <img src="<?= $foto_profil ?>" class="nav-foto" id="profileBtn">

         <div class="profile-dropdown" id="profileMenu">
  <a href="edit_profil.php">✏️ Edit Profil</a>

  <div class="dropdown-divider"></div>

  <a href="riwayat_pesanan.php">📦 Riwayat Pesanan</a>
  <a href="logout.php">🚪 Logout</a>
</div>

        </li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<section class="katalog">
  <h1>Katalog Buku</h1>

  <div class="book-grid">
    <?php foreach ($books as $b): ?>
      <div class="book-card">

        <img src="<?= $b['gambar'] ?>" alt="<?= $b['judul'] ?>">

        <h3><?= $b['judul'] ?></h3>
        <p><?= $b['penulis'] ?></p>
        <p class="harga">Rp <?= number_format($b['harga'],0,',','.') ?></p>

        <!-- FORM SUDAH BENAR -->
        <form action="tambah_keranjang.php" method="POST">
          <input type="hidden" name="id_produk" value="<?= $b['id_produk'] ?>">
          <input type="hidden" name="judul" value="<?= $b['judul'] ?>">
          <input type="hidden" name="penulis" value="<?= $b['penulis'] ?>">
          <input type="hidden" name="harga" value="<?= $b['harga'] ?>">
          <input type="hidden" name="gambar" value="<?= $b['gambar'] ?>">
          <button type="submit" class="btn">Beli</button>
        </form>

      </div>
    <?php endforeach; ?>
  </div>
</section>
<script>
  /* DROPDOWN PROFIL */
const profileBtn = document.getElementById("profileBtn");
const profileMenu = document.getElementById("profileMenu");

if(profileBtn){
  profileBtn.onclick = () => {
    profileMenu.style.display =
      profileMenu.style.display === "block" ? "none" : "block";
  };

  window.onclick = e => {
    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
      profileMenu.style.display = "none";
    }
  };
}
</script>

</body>
</html>
