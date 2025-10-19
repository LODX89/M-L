<?php include 'config.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>عقارات — M&L</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Cairo',sans-serif;background:#f5f7fa;margin:0;color:#1e293b;}
    header{background:white;padding:15px 8%;box-shadow:0 4px 20px rgba(0,0,0,0.05);display:flex;justify-content:space-between;align-items:center;}
    .logo{font-size:22px;font-weight:700;color:#00a5a5;}
    nav a{margin-right:15px;text-decoration:none;color:#1e293b;font-weight:600}
    nav a:hover{color:#00a5a5}
    .filter{padding:20px 8%;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;background:#fff;}
    .filter input, .filter select{padding:10px 14px;border:1px solid #cbd5e1;border-radius:8px;font-family:'Cairo';}
    .filter button{background:#00a5a5;color:white;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;font-weight:600}
    .filter button:hover{background:#008080}
    .grid{padding:40px 8%;display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:20px;}
    .card{background:white;border-radius:14px;box-shadow:0 4px 16px rgba(0,0,0,0.08);overflow:hidden;transition:.3s}
    .card:hover{transform:translateY(-4px);}
    .card img{width:100%;height:180px;object-fit:cover}
    .card-content{padding:15px}
    .card h3{margin:0 0 10px;font-size:18px;color:#00a5a5;}
    .card p{margin:5px 0;color:#475569;font-size:15px;}
    .price{font-weight:700;color:#008080;margin-top:10px;}
    footer{margin-top:40px;padding:20px 8%;background:white;text-align:center;color:#64748b;font-size:14px;}
  </style>
</head>
<body>

<header>
  <div class="logo">M&L للعقارات</div>
  <nav>
    <a href="index.php">الرئيسية</a>
    <a href="properties.php" style="color:#00a5a5;">العقارات</a>
    <a href="contact.php">تواصل معنا</a>
    <a href="add_property.php">اضف عقار</a> 
  </nav>
</header>

<section class="filter">
  <form method="GET">
    <input type="text" name="city" placeholder="المدينة" value="<?php echo $_GET['city'] ?? ''; ?>">
    <select name="type">
      <option value="">نوع العقار</option>
      <option value="شقة">شقة</option>
      <option value="فيلا">فيلا</option>
      <option value="أرض">أرض</option>
    </select>
    <input type="number" name="max_price" placeholder="أقصى سعر" value="<?php echo $_GET['max_price'] ?? ''; ?>">
    <button type="submit">بحث</button>
  </form>
</section>

<section class="grid">
  <?php
  $where = [];
  if(!empty($_GET['city'])) $where[] = "city LIKE '%".$conn->real_escape_string($_GET['city'])."%'";
  if(!empty($_GET['type'])) $where[] = "type='".$conn->real_escape_string($_GET['type'])."'";
  if(!empty($_GET['max_price'])) $where[] = "price <= ".(float)$_GET['max_price'];

  $sql = "SELECT * FROM properties";
  if($where) $sql .= " WHERE " . implode(" AND ", $where);
  $sql .= " ORDER BY id DESC";

  $res = $conn->query($sql);
  if($res->num_rows > 0){
    while($row = $res->fetch_assoc()){
      echo "<div class='card'>
              <img src='".htmlspecialchars($row['image'])."' alt=''>
              <div class='card-content'>
                <h3>".htmlspecialchars($row['title'])."</h3>
                <p>".htmlspecialchars($row['city'])." • ".htmlspecialchars($row['type'])."</p>
                <p class='price'>".number_format($row['price'],2)." ج.م</p>
                <p>".htmlspecialchars(mb_substr($row['description'],0,70))."...</p>
              </div>
            </div>";
    }
  }else{
    echo "<p style='grid-column:1 / -1;text-align:center;color:#64748b;'>لا توجد عقارات مطابقة للبحث.</p>";
  }
  ?>
</section>

<footer>
  © 2025 M&L للعقارات — جميع الحقوق محفوظة
</footer>

</body>
</html>