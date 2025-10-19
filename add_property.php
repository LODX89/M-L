<?php
session_start();
include 'config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $city = $conn->real_escape_string($_POST['city']);
    $type = $conn->real_escape_string($_POST['type']);
    $price = (float)$_POST['price'];
    $description = $conn->real_escape_string($_POST['description']);

    // رفع الصورة
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array(strtolower($ext), $allowed)){
            $imageName = time()."_".rand(1000,9999).".".$ext;
            $target = "uploads/".$imageName;
            if(!is_dir("uploads")) mkdir("uploads",0777,true);
            move_uploaded_file($_FILES['image']['tmp_name'], $target);

            // إدخال البيانات في قاعدة البيانات
            $sql = "INSERT INTO properties (title, city, type, price, image, description)
                    VALUES ('$title', '$city', '$type', '$price', '$target', '$description')";
            if($conn->query($sql)){
                $message = "تم إضافة العقار بنجاح!";
            } else {
                $message = "خطأ أثناء الإضافة: ".$conn->error;
            }
        } else {
            $message = "صيغة الصورة غير مدعومة!";
        }
    } else {
        $message = "الرجاء رفع صورة العقار!";
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>أضف عقار — M&L</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap" rel="stylesheet">
<style>
body{font-family:'Cairo',sans-serif;background:#f5f7fa;margin:0;color:#1e293b;}
header{background:white;padding:15px 8%;box-shadow:0 4px 20px rgba(0,0,0,0.05);display:flex;justify-content:space-between;align-items:center;}
.logo{font-size:22px;font-weight:700;color:#00a5a5;}
nav a{margin-right:15px;text-decoration:none;color:#1e293b;font-weight:600}
nav a:hover{color:#00a5a5}
.container{max-width:700px;margin:40px auto;padding:20px;background:white;border-radius:14px;box-shadow:0 4px 16px rgba(0,0,0,0.08);}
.container h2{color:#00a5a5;margin-bottom:20px;text-align:center;}
input, select, textarea{width:100%;padding:12px;margin-bottom:15px;border-radius:8px;border:1px solid #cbd5e1;font-family:'Cairo';}
button{background:#00a5a5;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer;font-weight:600}
button:hover{background:#008080}
.message{margin-bottom:15px;text-align:center;color:green;font-weight:600;}
</style>
</head>
<body>
<header>
  <div class="logo">M&L للعقارات</div>
  <nav>
    <a href="index.php">الرئيسية</a>
    <a href="properties.php">العقارات</a>
    <a href="add_property.php" style="color:#00a5a5;">أضف عقار</a>
    <a href="logout.php">تسجيل الخروج</a>
  </nav>
</header>

<div class="container">
<h2>أضف عقار جديد</h2>
<?php if($message) echo "<div class='message'>$message</div>"; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="عنوان العقار" required>
    <input type="text" name="city" placeholder="المدينة" required>
    <select name="type" required>
        <option value="">اختر النوع</option>
        <option value="شقة">شقة</option>
        <option value="فيلا">فيلا</option>
        <option value="أرض">أرض</option>
    </select>
    <input type="number" name="price" placeholder="السعر" required>
    <input type="file" name="image" accept="image/*" required>
    <textarea name="description" placeholder="وصف العقار" rows="4"></textarea>
    <button type="submit">إضافة العقار</button>
</form>
</div>
</body>
</html>
