<?php
session_start();
include 'inc/db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EventRent - หน้าแรก</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Sarabun', sans-serif; }
.fade-in { animation: fadeIn 0.3s ease-in; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">

<!-- Navbar -->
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
          <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
            <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
          </span>
        </a>
        <?php if (!isset($_SESSION['username'])): ?>
          <a href="login.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">เข้าสู่ระบบ</a>
        <?php else: ?>
          <span class="text-gray-700 font-medium">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
          <a href="logout.php" class="text-red-500 font-medium hover:underline">ออกจากระบบ</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="text-center py-12 fade-in">
  <h1 class="text-5xl font-bold text-gray-800 mb-4">🎪 EventRent</h1>
  <p class="text-xl text-gray-600 mb-8">ระบบเช่าอุปกรณ์งานอีเวนต์ครบครัน ง่าย สะดวก รวดเร็ว</p>
  <a href="products.php" class="bg-indigo-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition">
    เริ่มเช่าอุปกรณ์ →
  </a>
</section>

<!-- Why Choose Us Section -->
<section class="bg-white py-16 mt-10 shadow-inner">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-gray-800 mb-10">ทำไมต้องเลือก <span class="text-indigo-600">EventRent?</span></h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="p-6 rounded-xl border border-indigo-100 hover:shadow-md transition">
        <div class="text-3xl mb-3">✅</div>
        <h3 class="font-semibold text-lg text-gray-700 mb-2">อุปกรณ์คุณภาพสูง</h3>
        <p class="text-gray-500 text-sm">ตรวจสอบและบำรุงรักษาอย่างสม่ำเสมอ</p>
      </div>
      <div class="p-6 rounded-xl border border-indigo-100 hover:shadow-md transition">
        <div class="text-3xl mb-3">✅</div>
        <h3 class="font-semibold text-lg text-gray-700 mb-2">จัดส่งถึงที่</h3>
        <p class="text-gray-500 text-sm">บริการจัดส่งและติดตั้งโดยช่างผู้เชี่ยวชาญ</p>
      </div>
      <div class="p-6 rounded-xl border border-indigo-100 hover:shadow-md transition">
        <div class="text-3xl mb-3">✅</div>
        <h3 class="font-semibold text-lg text-gray-700 mb-2">ราคาเป็นธรรม</h3>
        <p class="text-gray-500 text-sm">ราคาชัดเจน ไม่มีค่าใช้จ่ายแอบแฝง</p>
      </div>
      <div class="p-6 rounded-xl border border-indigo-100 hover:shadow-md transition">
        <div class="text-3xl mb-3">✅</div>
        <h3 class="font-semibold text-lg text-gray-700 mb-2">สนับสนุน 24/7</h3>
        <p class="text-gray-500 text-sm">ทีมงานพร้อมให้คำปรึกษาตลอดเวลา</p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-center text-gray-600 py-6 border-t mt-10">
  © <?= date('Y') ?> EventRent | ระบบเช่าอุปกรณ์งานอีเวนต์ครบวงจร
</footer>

</body>
</html>
