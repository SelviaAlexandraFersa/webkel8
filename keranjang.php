<?php
session_start();
$nama_toko = "BukuKita";
$tahun = date("Y");
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Keranjang - <?= $nama_toko ?></title>
<link rel="stylesheet" href="style.css">
<style>
.cart-item form{display:inline-block}
.cart-container{display:flex;gap:25px;margin:40px auto;width:90%;max-width:1300px}
.cart-left{flex:2}
.cart-right{flex:1;background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.1)}
.cart-item{display:flex;gap:15px;padding:15px;background:#fff;border-radius:12px;box-shadow:0 2px 5px rgba(0,0,0,.08);margin-bottom:15px}
.cart-item img{width:90px;height:120px;object-fit:cover;border-radius:8px}
.cart-info{flex:1}
.cart-title{font-size:18px;font-weight:600}
.cart-penulis{font-size:14px;color:#666}
.qty-input{width:60px}
.btn-delete{background:#ff4444;color:#fff;border:none;padding:6px 12px;border-radius:6px}
.btn-checkout{margin-top:20px;width:100%;padding:14px;background:#007bff;color:#fff;border:none;font-size:18px;border-radius:8px}
.link-katalog{
  display:block;
  margin-top:12px;
  text-align:center;
  text-decoration:none;
  color:#007bff;
  font-weight:600;
}
@media(max-width:850px){.cart-container{flex-direction:column}}
</style>
</head>
<body>

<h1>Keranjang Belanja</h1>

<?php if(empty($cart)): ?>
  <p>Keranjang kosong.</p>
  <a href="katalog.php" class="link-katalog">← Kembali ke Katalog</a>
<?php else: ?>

<?php
$subtotal = 0;
foreach($cart as $c){
  $subtotal += $c['harga'] * $c['qty'];
}
?>

<div class="cart-container">

  <!-- ================= LEFT ================= -->
  <div class="cart-left">
  <?php foreach($cart as $idx => $c): ?>
    <div class="cart-item">
      <img src="<?= htmlspecialchars($c['gambar']) ?>">
      <div class="cart-info">
        <div class="cart-title"><?= htmlspecialchars($c['judul']) ?></div>
        <div class="cart-penulis"><?= htmlspecialchars($c['penulis']) ?></div>
        <div><b>Rp <?= number_format($c['harga'],0,',','.') ?></b></div>
      </div>

      <!-- UPDATE QTY -->
      <form action="update_cart.php" method="POST">
        <input type="hidden" name="index" value="<?= $idx ?>">
        <input type="number" name="qty" value="<?= $c['qty'] ?>" min="1" class="qty-input">
        <button>Update</button>
      </form>

      <!-- HAPUS -->
      <form action="remove_cart.php" method="POST">
        <input type="hidden" name="index" value="<?= $idx ?>">
        <button class="btn-delete">Hapus</button>
      </form>
    </div>
  <?php endforeach; ?>
  </div>

  <!-- ================= RIGHT ================= -->
  <div class="cart-right">
    <h2>Ringkasan</h2>

    <p>
      Total Belanja:<br>
      <b style="font-size:20px;">
        Rp <?= number_format($subtotal,0,',','.') ?>
      </b>
    </p>

    <form action="checkout.php" method="POST">
      <input type="hidden" name="total" value="<?= $subtotal ?>">
      <button class="btn-checkout">Checkout</button>
    </form>

    <!-- 🔥 LINK PILIH BUKU LAGI -->
    <a href="katalog.php" class="link-katalog">
      ← Pilih Buku Lagi
    </a>
  </div>

</div>
<?php endif; ?>

</body>
</html>
