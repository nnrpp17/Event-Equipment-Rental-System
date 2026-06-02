<?php
session_start();
include 'inc/db.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart_count = array_sum($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EventRent - อุปกรณ์</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<style>
#popup { display:none; position:fixed; top:20px; left:50%; transform:translateX(-50%); background:#10B981; color:#fff; padding:10px 20px; border-radius:8px; z-index:50; }
</style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100">

<nav class="bg-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="text-2xl font-bold text-indigo-600">🎪 EventRent</div>
      <div class="flex items-center space-x-4">
        <a href="index.php" class="hover:text-indigo-600 font-medium">หน้าแรก</a>
        <a href="products.php" class="hover:text-indigo-600 font-medium">อุปกรณ์</a>
        <a href="order_status.php" class="hover:text-indigo-600 font-medium">สถานะการเช่า</a>
        <a href="cart.php" class="relative bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
          🛒 ตะกร้า
          <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?= $cart_count ?></span>
        </a>
        <?php if(!isset($_SESSION['username'])): ?>
          <a href="login.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">เข้าสู่ระบบ</a>
        <?php else: ?>
          <span class="text-gray-700 font-medium">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
          <a href="logout.php" class="text-red-500 font-medium hover:underline">ออกจากระบบ</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">อุปกรณ์ให้เช่า</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach($products as $p): ?>
      <div class="bg-white rounded-xl shadow-lg overflow-hidden transition hover:shadow-xl">
        <img src="images/<?= htmlspecialchars($p['profile_image'] ?: 'no-image.png') ?>" class="w-full h-52 object-cover" alt="">
        <div class="p-6">
          <h3 class="text-xl font-semibold mb-1"><?= htmlspecialchars($p['product_name']) ?></h3>
          <p class="text-gray-600 mb-3"><?= htmlspecialchars($p['detail']) ?></p>
          <div class="flex justify-between items-center mb-3">
            <span class="text-indigo-600 font-bold text-lg">฿<?= number_format($p['price'],2) ?>/วัน</span>
            <span class="text-sm text-gray-500">คงเหลือ: <?= $p['stock'] ?></span>
          </div>
          <?php if(isset($_SESSION['username'])): ?>
            <button class="add-to-cart bg-indigo-600 text-white py-2 w-full rounded-lg hover:bg-indigo-700 transition" data-id="<?= $p['id'] ?>">🛒 เพิ่มในตะกร้า</button>
          <?php else: ?>
            <p class="text-center text-gray-500 italic mt-2">เข้าสู่ระบบเพื่อเช่าอุปกรณ์</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<div id="popup">✅ เพิ่มสินค้าในตะกร้าแล้ว!</div>

<script>
function showPopup(){ $("#popup").fadeIn(200).delay(1200).fadeOut(200); }

$(document).ready(function(){
  $(".add-to-cart").click(function(){
    let id = $(this).data("id");
    $.post("update_cart.php",{add_id:id},function(res){
      if(res.success){
        $("#cart-count").text(res.count);
        showPopup();
      }
    },"json");
  });
});
</script>
</body>
</html>
