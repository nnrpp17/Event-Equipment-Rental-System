<?php
session_start();
$conn = new mysqli("localhost", "root", "", "event_rental");
if ($conn->connect_error) die("Connection failed");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // ตรวจสอบ username ซ้ำ
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $user);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "ชื่อผู้ใช้นี้ถูกใช้แล้ว";
    } else {
        // เข้ารหัสรหัสผ่าน
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // บันทึกข้อมูลผู้ใช้ใหม่
        $stmt = $conn->prepare("INSERT INTO users (name, username, password, phone, created_at) VALUES (?,?,?,?,NOW())");
        $stmt->bind_param("ssss", $name, $user, $hashed_pass, $phone);
        $stmt->execute();

        // ดึง id ล่าสุด
        $user_id = $stmt->insert_id;

        // เก็บ session
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $user;

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก | EventRent</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap');
body, html {
    margin:0; padding:0; height:100%;
    font-family:'Sarabun', sans-serif;
    overflow:hidden;
}

/* Animated gradient background */
body {
    background: linear-gradient(-45deg, #ff6ec4, #7873f5, #42e695, #f8ff00);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    display:flex;
    justify-content:center;
    align-items:center;
}
@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Card */
.register-card {
    position: relative;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 2rem;
    padding: 3rem;
    width: 90%;
    max-width: 400px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    z-index: 10;
    color: white;
    text-align: center;
}

/* Input fields */
.register-card input {
    width: 100%;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    border-radius: 1rem;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.25);
    color: white;
    font-size: 1rem;
}

/* Button */
.register-card button {
    width: 100%;
    padding: 0.75rem;
    border-radius: 1rem;
    border: none;
    background: linear-gradient(90deg, #ff6ec4, #7873f5);
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}
.register-card button:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

/* Error message */
.error-msg {
    background: rgba(255,0,0,0.3);
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
    margin-bottom: 1rem;
}

/* Floating circles */
.circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.4;
    animation: float 15s infinite;
}
@keyframes float {
    0% { transform: translateY(0) scale(1); opacity:0.4; }
    50% { opacity:0.7; }
    100% { transform: translateY(-800px) scale(0.5); opacity:0; }
}
</style>
</head>
<body>

<!-- Floating circles -->
<div class="circle" style="width:80px;height:80px;left:10%;bottom:-100px;background:#fff;animation-duration:12s;"></div>
<div class="circle" style="width:50px;height:50px;left:40%;bottom:-50px;background:#fff;animation-duration:15s;"></div>
<div class="circle" style="width:100px;height:100px;left:70%;bottom:-120px;background:#fff;animation-duration:18s;"></div>
<div class="circle" style="width:60px;height:60px;left:85%;bottom:-80px;background:#fff;animation-duration:20s;"></div>

<div class="register-card">
    <h1 class="text-3xl font-bold mb-6">สมัครสมาชิก</h1>
    <?php if(!empty($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="name" placeholder="ชื่อ-นามสกุล" required>
        <input type="text" name="phone" placeholder="เบอร์โทร" required>
        <input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit">สมัครสมาชิก</button>
    </form>
    <p class="mt-4 text-sm">มีบัญชีแล้ว? <a href="login.php" class="underline text-white font-semibold">เข้าสู่ระบบ</a></p>
</div>

</body>
</html>
