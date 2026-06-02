<?php
session_start();
include 'inc/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- ตรวจสอบเจ้าของร้าน (owners) ---
    $stmt_owner = $conn->prepare("SELECT * FROM owners WHERE username=?");
    $stmt_owner->bind_param("s", $username);
    $stmt_owner->execute();
    $res_owner = $stmt_owner->get_result();

    if ($res_owner->num_rows === 1) {
        $owner = $res_owner->fetch_assoc();
        // ตรวจสอบรหัสผ่าน (plaintext หรือ hashed)
        if (password_verify($password, $owner['password'])) { 
            $_SESSION['owner_id'] = $owner['id'];
            $_SESSION['owner_name'] = $owner['name']; // แสดงชื่อเจ้าของร้าน
            header("Location: manager_orders.php");
            exit;
        } elseif ($password === $owner['password']) { 
            // ถ้า plaintext
            $_SESSION['owner_id'] = $owner['id'];
            $_SESSION['owner_name'] = $owner['name'];
            header("Location: manager_orders.php");
            exit;
        }
    }

    // --- ตรวจสอบลูกค้า (users) ---
    $stmt_user = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt_user->bind_param("s", $username);
    $stmt_user->execute();
    $res_user = $stmt_user->get_result();

    if ($res_user->num_rows === 1) {
        $user = $res_user->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } elseif ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        }
    }

    $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ | EventRent</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap');
body, html { margin:0; padding:0; height:100%; font-family:'Sarabun',sans-serif; overflow:hidden; }
body { background: linear-gradient(-45deg,#ff6ec4,#7873f5,#42e695,#f8ff00); background-size:400% 400%; animation:gradientBG 15s ease infinite; display:flex; justify-content:center; align-items:center; }
@keyframes gradientBG { 0% {background-position:0% 50%;} 50% {background-position:100% 50%;} 100% {background-position:0% 50%;} }
.login-card { position: relative; background: rgba(255,255,255,0.15); backdrop-filter: blur(15px); border-radius:2rem; padding:3rem; width:90%; max-width:400px; box-shadow:0 20px 50px rgba(0,0,0,0.3); z-index:10; color:white; text-align:center; }
.login-card input { width:100%; padding:0.75rem 1rem; margin-bottom:1rem; border-radius:1rem; border:none; outline:none; background: rgba(255,255,255,0.25); color:white; font-size:1rem; }
.login-card button { width:100%; padding:0.75rem; border-radius:1rem; border:none; background: linear-gradient(90deg,#ff6ec4,#7873f5); color:white; font-weight:600; cursor:pointer; transition:all 0.3s ease; }
.login-card button:hover { transform:translateY(-3px); box-shadow:0 10px 20px rgba(0,0,0,0.3); }
.error-msg { background: rgba(255,0,0,0.3); padding:0.5rem 1rem; border-radius:0.75rem; margin-bottom:1rem; }
.circle { position:absolute; border-radius:50%; opacity:0.4; animation: float 15s infinite; }
@keyframes float { 0% { transform: translateY(0) scale(1); opacity:0.4; } 50% { opacity:0.7; } 100% { transform: translateY(-800px) scale(0.5); opacity:0; } }
</style>
</head>
<body>

<!-- Floating circles -->
<div class="circle" style="width:80px;height:80px;left:10%;bottom:-100px;background:#fff;animation-duration:12s;"></div>
<div class="circle" style="width:50px;height:50px;left:40%;bottom:-50px;background:#fff;animation-duration:15s;"></div>
<div class="circle" style="width:100px;height:100px;left:70%;bottom:-120px;background:#fff;animation-duration:18s;"></div>
<div class="circle" style="width:60px;height:60px;left:85%;bottom:-80px;background:#fff;animation-duration:20s;"></div>

<div class="login-card">
    <h1 class="text-3xl font-bold mb-6">เข้าสู่ระบบ</h1>
    <?php if(!empty($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>
    <p class="mt-4 text-sm">ยังไม่มีบัญชี? <a href="register.php" class="underline text-white font-semibold">สมัครสมาชิก</a></p>
</div>

</body>
</html>
