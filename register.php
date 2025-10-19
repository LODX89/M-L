<?php
session_start();
include "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST["username"]);
  $password = trim($_POST["password"]);
  $confirm  = trim($_POST["confirm"]);

  if (!empty($username) && !empty($password) && !empty($confirm)) {
    if ($password === $confirm) {
      $check = $conn->query("SELECT * FROM users WHERE username='$username'");
      if ($check->num_rows > 0) {
        $error = "❌ اسم المستخدم موجود بالفعل!";
      } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed')";
        if ($conn->query($sql) === TRUE) {
          $_SESSION['username'] = $username;
          header("Location: login.php");
          exit;
        } else {
          $error = "⚠️ حدث خطأ أثناء إنشاء الحساب!";
        }
      }
    } else {
      $error = "❌ كلمتا المرور غير متطابقتين.";
    }
  } else {
    $error = "⚠️ من فضلك املأ جميع الحقول.";
  }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>إنشاء حساب — M&L للعقارات</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Cairo',sans-serif;background:#f7f8fa;margin:0;padding:0;color:#1e293b;}
    .container{max-width:420px;margin:80px auto;background:#fff;padding:40px;border-radius:20px;box-shadow:0 8px 24px rgba(0,0,0,0.08);}
    h2{text-align:center;color:#008080;margin-bottom:20px;}
    form input{width:100%;padding:12px;margin-bottom:14px;border:1px solid #cbd5e1;border-radius:10px;font-size:15px;}
    button{width:100%;background:#00a5a5;color:#fff;border:none;padding:12px;border-radius:10px;font-weight:600;cursor:pointer;transition:.3s;}
    button:hover{background:#008080;}
    .msg-success{color:#00a060;text-align:center;margin-bottom:10px;}
    .msg-error{color:#d00;text-align:center;margin-bottom:10px;}
    a{text-decoration:none;color:#00a5a5;}
    a:hover{text-decoration:underline;}
  </style>
</head>
<body>
  <div class="container">
    <h2>إنشاء حساب جديد</h2>
    <?php
      if (!empty($success)) echo "<div class='msg-success'>$success</div>";
      if (!empty($error)) echo "<div class='msg-error'>$error</div>";
    ?>
    <form method="POST">
      <input type="text" name="username" placeholder="اسم المستخدم" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>
      <input type="password" name="confirm" placeholder="تأكيد كلمة المرور" required>
      <button type="submit">إنشاء الحساب</button>
    </form>
    <p style="text-align:center;margin-top:15px;">لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
  </div>
</body>
</html>
