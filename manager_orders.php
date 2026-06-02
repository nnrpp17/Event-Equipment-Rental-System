<?php 
session_start();
include 'inc/db.php';

// ตรวจสอบว่าผู้จัดการล็อกอินแล้วหรือยัง
if (!isset($_SESSION['owner_id'])) {
    header("Location: login.php");
    exit;
}

// ดึงข้อมูลเจ้าของ
$stmt_owner = $conn->prepare("SELECT * FROM owners WHERE id = ?");
$stmt_owner->bind_param("i", $_SESSION['owner_id']);
$stmt_owner->execute();
$res_owner = $stmt_owner->get_result();
$owner = $res_owner->fetch_assoc();

// อัปเดตสถานะคำสั่งซื้อ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt_update = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt_update->bind_param("si", $status, $order_id);
    $stmt_update->execute();
    $stmt_update->close();

    $_SESSION['message'] = "อัปเดตสถานะคำสั่งซื้อ #$order_id เรียบร้อยแล้ว!";
    header("Location: manager_orders.php");
    exit;
}

// ดึงคำสั่งซื้อทั้งหมด พร้อมรายการสินค้าและข้อมูลผู้ใช้
$sql = "SELECT o.id as order_id, o.user_id, u.username, o.start_date, o.end_date, o.status, o.created_at, o.payment_method,
               p.product_name, oi.quantity, oi.price_per_day, oi.days, oi.subtotal
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        ORDER BY o.created_at DESC, o.id DESC";

$result = $conn->query($sql);

// จัดกลุ่มคำสั่งซื้อ
$orders = [];
while($row = $result->fetch_assoc()){
    $oid = $row['order_id'];
    if(!isset($orders[$oid])){
        $orders[$oid] = [
            'user' => $row['username'],
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'status' => $row['status'],
            'created_at' => $row['created_at'],
            'payment_method' => $row['payment_method'],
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
<title>จัดการคำสั่งซื้อ | EventRent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Sarabun', sans-serif; background-color: #f0f2f5; }
.order-card { background: #fff; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 20px; }
.status-badge { padding: 6px 14px; border-radius: 20px; color: white; font-weight: 500; display:flex; align-items:center; gap:5px; }
.status-pending { background-color: #f0ad4e; }  
.status-shipped { background-color: #0275d8; }  
.status-returned { background-color: #5cb85c; }
.table th, .table td { vertical-align: middle; }
.navbar-brand { font-weight: bold; font-size: 1.5rem; }
.alert-position { position: fixed; top: 80px; right: 20px; z-index: 1050; min-width: 300px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand text-primary" href="manager_orders.php">🎪 EventRent</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link text-dark" href="manager_orders.php">คำสั่งซื้อ</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown">
            👤 <?= htmlspecialchars($owner['name']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Flash message -->
<?php if(isset($_SESSION['message'])): ?>
<div class="alert alert-success alert-dismissible fade show alert-position" role="alert">
  <?= $_SESSION['message'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['message']); endif; ?>

<div class="container mt-4">
    <h3 class="text-center mb-4">รายการคำสั่งซื้อทั้งหมด</h3>

    <?php if(!empty($orders)): ?>
        <?php foreach($orders as $order_id => $order): ?>
            <div class="order-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <h5>คำสั่งซื้อ #<?= htmlspecialchars($order_id) ?> (ผู้ใช้: <?= htmlspecialchars($order['user']) ?>)</h5>
                    <form method="post" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="order_id" value="<?= $order_id ?>">
                        <select name="status" class="form-select form-select-sm">
                            <option value="รอจัดส่ง" <?= $order['status']=='รอจัดส่ง'?'selected':'' ?>>⏳ รอจัดส่ง</option>
                            <option value="จัดส่งแล้ว" <?= $order['status']=='จัดส่งแล้ว'?'selected':'' ?>>🚚 จัดส่งแล้ว</option>
                            <option value="คืนแล้ว" <?= $order['status']=='คืนแล้ว'?'selected':'' ?>>✅ คืนแล้ว</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">อัปเดต</button>
                    </form>
                </div>

                <p><strong>วันที่เช่า:</strong> <?= htmlspecialchars($order['start_date']) ?></p>
                <p><strong>วันคืน:</strong> <?= htmlspecialchars($order['end_date']) ?></p>
                <p><strong>วันที่สั่งซื้อ:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
                <p><strong>ช่องทางชำระเงิน:</strong> <?= htmlspecialchars($order['payment_method'] ?? '-') ?></p>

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
                            <?php $total = 0; foreach($order['items'] as $item): 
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
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted mt-5">
            <h5>ยังไม่มีคำสั่งซื้อในระบบ</h5>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
