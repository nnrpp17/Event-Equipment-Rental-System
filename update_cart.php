<?php
session_start();
header('Content-Type: application/json');
include 'inc/db.php';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// โหลดสินค้า
$products = [];
$res = $conn->query("SELECT * FROM products");
while($row = $res->fetch_assoc()) $products[$row['id']] = $row;

// เพิ่มสินค้า
if(isset($_POST['add_id'])){
    $id = intval($_POST['add_id']);
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    $count = array_sum($_SESSION['cart']);
    echo json_encode(['success'=>true,'count'=>$count]);
    exit;
}

// อัปเดตจำนวน
if(isset($_POST['update_id'], $_POST['qty'])){
    $id = intval($_POST['update_id']);
    $qty = max(1,intval($_POST['qty']));
    if(isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = $qty;
    echo json_encode(['success'=>true]);
    exit;
}

// ลบสินค้า
if(isset($_POST['remove_id'])){
    $id = intval($_POST['remove_id']);
    unset($_SESSION['cart'][$id]);
    echo json_encode(['success'=>true]);
    exit;
}

// ดึงข้อมูล cart
if(isset($_GET['fetch'])){
    $cart = [];
    $total = 0;
    foreach($_SESSION['cart'] as $id=>$qty){
        if(isset($products[$id])){
            $p = $products[$id];
            $subtotal = $p['price'] * $qty;
            $total += $subtotal;
            $cart[] = [
                'id' => $p['id'],
                'name' => $p['product_name'],
                'price' => floatval($p['price']),
                'qty' => $qty,
                'subtotal' => $subtotal,
                'image' => $p['profile_image']
            ];
        }
    }
    $count = array_sum($_SESSION['cart']);
    echo json_encode(['cart'=>$cart,'total'=>$total,'count'=>$count]);
    exit;
}

echo json_encode(['success'=>false]);
