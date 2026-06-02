<?php
session_start();

// ล้าง session ของ user หรือ owner
if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);
}

if (isset($_SESSION['owner_id'])) {
    unset($_SESSION['owner_id']);
    unset($_SESSION['owner_name']);
}

// ทำลาย session ทั้งหมด
session_destroy();

// redirect กลับไปหน้า login
header("Location: index.php");
exit;
