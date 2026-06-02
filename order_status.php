<?php
session_start();
include 'inc/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ดึง user_id
$stmt_user = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt_user->bind_param("s", $_SESSION['username']);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
if($res_user->num_rows === 1){
    $user = $res_user->fetch_assoc();
    $user_id = $user['id'];
} else {
    header("Location: login.php");
    exit;
}

// ดึงคำสั่งซื้อพร้อมรายการสินค้า
$sql = "SELECT o.id as order_id, o.start_date, o.end_date, o.status, o.created_at,
               p.product_name, oi.quantity, oi.price_per_day, oi.days, oi.subtotal
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC, o.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while($row = $result->fetch_assoc()){
    $oid = $row['order_id'];
    if(!isset($orders[$oid])){
        $orders[$oid] = [
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'status' => $row['status'],
            'created_at' => $row['created_at'],
            'items' => []
        ];
    }
    $orders[$oid]['items'][] = [
        'name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price_per_day' => $row['price_per_day'],
        'days' => $row['days'],
        'subtotal' => $row['subtotal']
    ];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สถานะคำสั่งซื้อ | EventRent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Sarabun', sans-serif; background-color: #f9f9f9; }
.order-card { background: #fff; border-radius: 15px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 20px; }
.status-badge { padding: 6px 14px; border-radius: 20px; color: white; font-weight: 500; display: flex; align-items: center; gap:5px; }
.status-pending { background-color: #f0ad4e; }  /* รอจัดส่ง */
.status-shipped { background-color: #0275d8; }  /* จัดส่งแล้ว */
.status-returned { background-color: #5cb85c; } /* คืนแล้ว */
.table th, .table td { vertical-align: middle; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="bg-white shadow-lg sticky-top">
  <div class="container d-flex justify-content-between align-items-center py-3">
    <div class="fs-4 fw-bold text-primary">🎪 EventRent</div>
    <div class="d-flex align-items-center gap-3">
      <a href="index.php" class="text-decoration-none text-dark fw-medium">หน้าแรก</a>
      <a href="products.php" class="text-decoration-none text-dark fw-medium">อุปกรณ์</a>
      <a href="order_status.php" class="text-decoration-none text-dark fw-medium">สถานะการเช่า</a>
      <a href="cart.php" class="position-relative text-decoration-none text-white bg-primary px-3 py-1 rounded">
        🛒 ตะกร้า
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
        </span>
      </a>
      <span class="fw-medium">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
      <a href="logout.php" class="text-danger fw-medium text-decoration-none">ออกจากระบบ</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3 class="text-center mb-4">สถานะคำสั่งซื้อของคุณ</h3>

    <?php if(!empty($orders)): ?>
        <?php foreach($orders as $order_id => $order): ?>
            <div class="order-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>คำสั่งซื้อ #<?= htmlspecialchars($order_id) ?></h5>
                    <?php
                        $status = $order['status'];
                        $badgeClass = $icon = '';
                        if ($status == 'รอจัดส่ง') { $badgeClass='status-pending'; $icon='⏳'; }
                        elseif ($status == 'จัดส่งแล้ว') { $badgeClass='status-shipped'; $icon='🚚'; }
                        elseif ($status == 'คืนแล้ว') { $badgeClass='status-returned'; $icon='✅'; }
                    ?>
                    <span class="status-badge <?= $badgeClass ?>"><?= $icon ?> <?= htmlspecialchars($status) ?></span>
                </div>

                <p><strong>วันที่เช่า:</strong> <?= htmlspecialchars($order['start_date']) ?></p>
                <p><strong>วันคืน:</strong> <?= htmlspecialchars($order['end_date']) ?></p>
                <p><strong>วันที่สั่งซื้อ:</strong> <?= htmlspecialchars($order['created_at']) ?></p>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>สินค้า</th>
                                <th>จำนวน</th>
                                <th>ราคา/วัน</th>
                                <th>จำนวนวัน</th>
                                <th>รวม</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total=0; foreach($order['items'] as $item): 
                                $total += $item['subtotal'];
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['name']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= number_format($item['price_per_day'],2) ?></td>
                                    <td><?= $item['days'] ?></td>
                                    <td><?= number_format($item['subtotal'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">รวมทั้งหมด:</th>
                                <th><?= number_format($total,2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>
                <p class="text-muted small">หากมีข้อสงสัย กรุณาติดต่อฝ่ายบริการลูกค้า</p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted mt-5">
            <h5>ยังไม่มีคำสั่งซื้อของคุณในตอนนี้</h5>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
