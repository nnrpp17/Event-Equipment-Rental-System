<?php
session_start();
include 'inc/db.php';

// ตรวจสอบล็อกอิน
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ดึง user_id
$stmt_user = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt_user->bind_param("s", $_SESSION['username']);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
if ($res_user->num_rows === 1) {
    $user_id = $res_user->fetch_assoc()['id'];
} else {
    header("Location: login.php");
    exit;
}

// ดึงสินค้าในตะกร้า
$cart_items = [];
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $row['qty'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['qty'] * $row['price'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// เมื่อกดยืนยันชำระเงิน
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $payment_method = $_POST['payment_method'];
    $bank_slip = null;
    $card_number = $_POST['card_number'] ?? null;

    // อัปโหลดสลิป
    if ($payment_method === 'bank' && isset($_FILES['bank_slip']) && $_FILES['bank_slip']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/slips/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES['bank_slip']['name']);
        $target_file = $target_dir . $file_name;
        move_uploaded_file($_FILES['bank_slip']['tmp_name'], $target_file);
        $bank_slip = $target_file;
    }

    // เพิ่มคำสั่งซื้อ
    $stmt = $conn->prepare("INSERT INTO orders (user_id, start_date, end_date, address, phone, payment_method, payment_status, bank_slip, card_number, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?, 'รอจัดส่ง', NOW(), NOW())");
    $stmt->bind_param("isssssss", $user_id, $start_date, $end_date, $address, $phone, $payment_method, $bank_slip, $card_number);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // เพิ่ม order_items
    foreach ($cart_items as $item) {
        $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
        if ($days < 1) $days = 1;
        $subtotal = $item['price'] * $item['qty'] * $days;

        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_per_day, days, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("iiiidd", $order_id, $item['id'], $item['qty'], $item['price'], $days, $subtotal);
        $stmt2->execute();
        $stmt2->close();
    }

    // ล้างตะกร้า
    unset($_SESSION['cart']);
    echo "<script>alert('บันทึกคำสั่งซื้อเรียบร้อย!'); window.location='order_status.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | EventRent</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
    <div class="text-2xl font-bold text-indigo-600">🎪 EventRent</div>
    <div class="flex items-center space-x-4">
      <a href="index.php" class="hover:text-indigo-600 font-medium">หน้าแรก</a>
      <a href="products.php" class="hover:text-indigo-600 font-medium">อุปกรณ์</a>
      <a href="order_status.php" class="hover:text-indigo-600 font-medium">สถานะการเช่า</a>
      <a href="cart.php" class="relative bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700">
        🛒 ตะกร้า
        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
          <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
        </span>
      </a>
      <span class="text-gray-700 font-medium">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
      <a href="logout.php" class="text-red-500 font-medium hover:underline">ออกจากระบบ</a>
    </div>
  </div>
</nav>

<div class="max-w-5xl mx-auto bg-white rounded-xl shadow-xl p-6 mt-6 mb-10">
<h2 class="text-3xl font-bold text-gray-800 mb-6">🛒 ตรวจสอบรายการและชำระเงิน</h2>

<form method="POST" enctype="multipart/form-data">
<!-- ตารางสินค้า -->
<div class="overflow-x-auto mb-6">
<table class="w-full table-auto border-collapse">
<thead>
<tr class="bg-gray-100">
<th class="border px-3 py-2 text-left">สินค้า</th>
<th class="border px-3 py-2 text-right">ราคา/วัน</th>
<th class="border px-3 py-2 text-center">จำนวน</th>
<th class="border px-3 py-2 text-right">รวม</th>
</tr>
</thead>
<tbody id="cart-body">
<?php foreach($cart_items as $item): ?>
<tr data-id="<?= $item['id'] ?>">
<td class="border px-3 py-2"><?= htmlspecialchars($item['product_name']) ?></td>
<td class="border px-3 py-2 text-right price"><?= number_format($item['price'],2) ?></td>
<td class="border px-3 py-2 text-center qty"><?= $item['qty'] ?></td>
<td class="border px-3 py-2 text-right subtotal"><?= number_format($item['subtotal'],2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot>
<tr>
<td colspan="3" class="text-right font-bold px-3 py-2">รวมทั้งหมด:</td>
<td class="text-right font-bold px-3 py-2" id="grand_total"><?= number_format($total,2) ?></td>
</tr>
</tfoot>
</table>
</div>

<!-- วันที่เช่า -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
<div>
<label class="block mb-2 font-semibold">วันที่เริ่มเช่า:</label>
<input type="date" name="start_date" id="start_date" class="border rounded px-3 py-2 w-full" required>
</div>
<div>
<label class="block mb-2 font-semibold">วันคืน:</label>
<input type="date" name="end_date" id="end_date" class="border rounded px-3 py-2 w-full" required>
</div>
</div>

<!-- ข้อมูลลูกค้า -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
<input type="text" name="name" id="name" placeholder="ชื่อ-นามสกุล" class="border rounded px-3 py-2 w-full" required>
<input type="text" name="phone" id="phone" placeholder="เบอร์โทร" class="border rounded px-3 py-2 w-full" required>
</div>

<!-- ที่อยู่ + แผนที่ -->
<div class="mb-4">
<label class="block mb-2 font-semibold">เลือกที่อยู่จากแผนที่:</label>
<div id="map" style="height:300px;"></div>
<input type="text" name="address" id="address" placeholder="ระบุที่อยู่เพิ่มเติม" class="border rounded px-3 py-2 w-full mt-2" required>
</div>

<!-- วิธีชำระเงิน -->
<div class="mb-4">
<label class="block mb-2 font-semibold">วิธีชำระเงิน:</label>
<select name="payment_method" id="payment_method" class="border rounded px-3 py-2 w-full">
<option value="bank">โอนเงินผ่านธนาคาร</option>
<option value="card">บัตรเครดิต</option>
<option value="cod">เงินสด (เก็บปลายทาง)</option>
</select>
</div>

<!-- ช่องโอนเงิน -->
<div id="bank_info" class="mb-4">
<p>โอนเงินเข้าบัญชี: <strong>123-456-7890 ธนาคารกสิกรไทย</strong></p>
<label class="block mt-2">อัปโหลดสลิป:
<input type="file" name="bank_slip" id="bank_slip" class="border rounded px-2 py-1 w-full">
</label>
</div>

<!-- บัตรเครดิต -->
<div id="card_info" class="hidden mb-4 space-y-2">
<input type="text" name="card_number" id="card_number" placeholder="เลขบัตรเครดิต" class="border rounded px-3 py-2 w-full">
<div class="grid grid-cols-2 gap-2">
<input type="text" id="expiry" placeholder="MM/YY" class="border rounded px-3 py-2 w-full">
<input type="text" id="cvv" placeholder="CVV" class="border rounded px-3 py-2 w-full">
</div>
</div>

<!-- เงินสด -->
<div id="cod_info" class="hidden mb-4">
<p class="text-green-600 font-semibold">💵 ชำระเงินสดปลายทาง</p>
</div>

<!-- รวมทั้งหมด -->
<div class="text-right font-bold text-xl mb-4">รวมทั้งหมด: <span id="grand_total_display"><?= number_format($total,2) ?></span> บาท</div>

<button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">ยืนยันและชำระเงิน</button>
</form>
</div>

<script>
// Leaflet Map
let map = L.map('map').setView([13.7563, 100.5018], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let marker;
map.on('click', function(e){
    if(marker) map.removeLayer(marker);
    marker = L.marker(e.latlng).addTo(map);
    $('#address').val(`Lat:${e.latlng.lat.toFixed(6)}, Lng:${e.latlng.lng.toFixed(6)}`);
});

// Payment method toggle
$('#payment_method').change(function(){
    let val = $(this).val();
    $('#bank_info,#card_info,#cod_info').hide();
    if(val==='bank') $('#bank_info').show();
    else if(val==='card') $('#card_info').show();
    else if(val==='cod') $('#cod_info').show();
});

// Update totals by days
function updateTotals(){
    let start = new Date($('#start_date').val());
    let end = new Date($('#end_date').val());
    if(!start || !end) return;
    let days = (end - start)/(1000*60*60*24);
    if(days<1) days=1;
    let grandTotal = 0;
    $('#cart-body tr').each(function(){
        let price = parseFloat($(this).find('.price').text());
        let qty = parseInt($(this).find('.qty').text());
        let subtotal = price * qty * days;
        $(this).find('.subtotal').text(subtotal.toFixed(2));
        grandTotal += subtotal;
    });
    $('#grand_total_display').text(grandTotal.toFixed(2));
}
$('#start_date, #end_date').change(updateTotals);
</script>
</body>
</html>
