<?php
session_start();
include "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST["name"];
  $email = $_POST["email"];
  $message = $_POST["message"];

  if (!empty($name) && !empty($email) && !empty($message)) {
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    if ($conn->query($sql) === TRUE) {
      $success = "✅ تم إرسال رسالتك بنجاح، شكرًا لتواصلك معنا!";
    } else {
      $error = "⚠️ حدث خطأ أثناء إرسال الرسالة!";
    }
  } else {
    $error = "❌ من فضلك املأ جميع الحقول.";
  }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>تواصل معنا — M&L للعقارات</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Cairo',sans-serif;background:#f7f8fa;margin:0;padding:0;color:#1e293b;}
    header{background:#fff;padding:16px 8%;display:flex;align-items:center;justify-content:space-between;box-shadow:0 6px 20px rgba(0,0,0,0.05);}
    .brand{display:flex;align-items:center;gap:10px;}
    .logo{width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#00a5a5,#008080);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:18px;}
    nav a{margin:0 12px;text-decoration:none;color:#1e293b;font-weight:600;}
    nav a:hover{color:#00a5a5;}
    .container{max-width:600px;margin:60px auto;background:#fff;padding:40px;border-radius:20px;box-shadow:0 8px 24px rgba(0,0,0,0.08);}
    h2{text-align:center;color:#008080;margin-bottom:20px;}
    form input,form textarea{width:100%;padding:12px;margin-bottom:14px;border:1px solid #cbd5e1;border-radius:10px;font-size:15px;}
    button{width:100%;background:#00a5a5;color:#fff;border:none;padding:12px;border-radius:10px;font-weight:600;cursor:pointer;transition:.3s;}
    button:hover{background:#008080;}
    .msg-success{color:#00a060;text-align:center;margin-bottom:10px;}
    .msg-error{color:#d00;text-align:center;margin-bottom:10px;}
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <div class="logo">M&L</div>
      <h1>M&L للعقارات</h1>
    </div>
    <nav>
      <a href="index.php">الرئيسية</a>
      <a href="contact.php" style="color:#00a5a5;">تواصل معنا</a>
      <a href="logout.php" style="color:#d00;">خروج</a>
      <a href="add_property.php">اضف عقار</a> 
    </nav>
  </header>

  <div class="container">
    <h2>📬 تواصل معنا</h2>
    <?php
      if (!empty($success)) echo "<div class='msg-success'>$success</div>";
      if (!empty($error)) echo "<div class='msg-error'>$error</div>";
    ?>
    <form method="POST">
      <input type="text" name="name" placeholder="الاسم الكامل" required>
      <input type="email" name="email" placeholder="البريد الإلكتروني" required>
      <textarea name="message" rows="5" placeholder="اكتب رسالتك هنا..." required></textarea>
      <button type="submit">إرسال الرسالة</button>
    </form>
  </div>
</body>
</html>