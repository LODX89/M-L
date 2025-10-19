<?php
session_start();
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM users ";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $_SESSION["username"] = $username;
    header("Location: index.php");
    exit();
  } else {
    $error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
  }
}


?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>تسجيل الدخول - M&L</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap" rel="stylesheet">
<style>
body{font-family:'Cairo',sans-serif;background:#f7f8fa;margin:0;display:flex;justify-content:center;align-items:center;height:100vh;}
.container{background:#fff;padding:40px;border-radius:20px;box-shadow:0 8px 24px rgba(0,0,0,0.08);width:350px;text-align:center;}
.logo{width:70px;height:70px;margin:auto;border-radius:16px;background:linear-gradient(135deg,#00a5a5,#008080);color:#fff;font-size:26px;font-weight:800;display:flex;justify-content:center;align-items:center;}
h2{margin:20px 0;color:#008080;}
input{width:100%;padding:12px;margin-bottom:14px;border:1px solid #cbd5e1;border-radius:10px;font-size:15px;}
button{width:100%;background:#00a5a5;color:#fff;border:none;padding:12px;border-radius:10px;font-weight:600;cursor:pointer;transition:.3s;}
button:hover{background:#008080;}
.error{color:#d00;margin-bottom:10px;}
</style>
</head>
<body>
<div class="container">
  <div class="logo">M&L</div>
  <h2>تسجيل الدخول</h2>
  <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>
  <form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <button type="submit">دخول</button>
  </form>
</div>
</body>
</html>