<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
  header("Location: register.php");
  exit;
}
$username = $_SESSION['username'];
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>M&L Real Estate — الرئيسية</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f7f8fa;
      --surface:#ffffff;
      --text:#1e293b;
      --muted:#64748b;
      --accent:#00a5a5;
      --accent-dark:#008080;
      --shadow:0 8px 24px rgba(0,0,0,0.06);
      --radius:20px;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Cairo',sans-serif;background:var(--bg);color:var(--text);}
    header{background:var(--surface);box-shadow:var(--shadow);position:sticky;top:0;z-index:50;padding:16px 8%;display:flex;align-items:center;justify-content:space-between;}
    .brand{display:flex;align-items:center;gap:12px}
    .logo{width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,var(--accent),var(--accent-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:20px;}
    .brand h1{font-size:20px;margin:0;}
    nav{display:flex;align-items:center;gap:18px;}
    nav a{color:var(--text);font-weight:600;transition:.3s;text-decoration:none}
    nav a:hover{color:var(--accent)}
    .cta{background:linear-gradient(90deg,var(--accent),var(--accent-dark));color:white;padding:10px 18px;border-radius:12px;font-weight:600;cursor:pointer;transition:.3s}
    .cta:hover{opacity:.9}
    .hero{padding:80px 8%;display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:40px;align-items:center;}
    .hero-text h2{font-size:38px;line-height:1.2;margin-bottom:12px;}
    .hero-text p{color:var(--muted);margin-bottom:22px;font-size:17px;}
    .hero-text .search{display:flex;gap:8px;}
    .search input,.search select{padding:12px 14px;border-radius:10px;border:1px solid #e2e8f0;flex:1;font-size:15px}
    .search button{background:var(--accent);border:none;color:white;padding:12px 18px;border-radius:10px;cursor:pointer;transition:.3s}
    .search button:hover{background:var(--accent-dark)}
    .welcome{background:#e0f7f7;padding:20px 8%;text-align:center;font-size:18px;font-weight:600;color:var(--accent-dark)}
    .properties{padding:40px 8%;}
    .properties h3{text-align:center;font-size:28px;margin-bottom:30px;}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;}
    .card{background:var(--surface);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);transition:.3s;display:flex;flex-direction:column;}
    .card:hover{transform:translateY(-6px)}
    .card img{width:100%;height:180px;object-fit:cover}
    .card-content{padding:16px;flex:1;display:flex;flex-direction:column;justify-content:space-between}
    .card-content h4{margin-bottom:8px;font-size:18px;}
    .card-content p{font-size:14px;color:var(--muted);margin-bottom:10px;}
    .price{font-weight:700;color:var(--accent-dark)}
    .tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;}
    .tag{background:rgba(0,165,165,0.1);color:var(--accent-dark);padding:4px 8px;border-radius:8px;font-size:12px;}
    footer{padding:20px 8%;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:14px;background:var(--surface);margin-top:60px;}
    @media(max-width:700px){.hero-text h2{font-size:28px}.hero{padding:60px 4%;}.properties{padding:40px 4%}}
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <div class="logo">M&L</div>
      <h1>M&L للعقارات</h1>
    </div>
    <nav>
      <a href="index.php" style="color:var(--accent-dark);font-weight:700;">الرئيسية</a>
      <a href="properties.php">العقارات</a>'
       <a href="add_property.php">اضف عقار</a> 
      <a href="contact.php">تواصل معنا</a>
      <a href="logout.php" class="cta">تسجيل الخروج</a>
    </nav>
  </header>

  <div class="welcome">مرحبًا بك، <?php echo htmlspecialchars($username); ?> 👋</div>

  <section class="hero">
    <div class="hero-text">
      <h2>اكتشف أفضل العقارات بأسهل تجربة</h2>
      <p>ابحث عن بيت أحلامك بسهولة وسرعة مع M&L للعقارات.</p>
      <div class="search">
        <input placeholder="ابحث عن المدينة أو المنطقة...">
        <select><option>الكل</option><option>للبيع</option><option>للإيجار</option></select>
        <button>ابحث الآن</button>
      </div>
    </div>
    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=800" alt="مبنى حديث" style="border-radius:var(--radius);box-shadow:var(--shadow);width:100%;object-fit:cover">
  </section>

  <section class="properties">
    <h3>عقارات مميزة</h3>
    <div class="grid">
      <div class="card">
        <img src="https://images.unsplash.com/photo-1572120360610-d971b9b50b82?q=80&w=1000" alt="فيلا">
        <div class="card-content">
          <div>
            <h4>فيلا فاخرة في الشيخ زايد</h4>
            <p>5 غرف، 4 حمامات، حوض سباحة</p>
          </div>
          <div class="price">ج.م 11,500,000</div>
          <div class="tags"><span class="tag">للبيع</span><span class="tag">مساحة 480م</span></div>
        </div>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?q=80&w=1000" alt="شقة">
        <div class="card-content">
          <div>
            <h4>شقة 3 غرف في المعادي</h4>
            <p>إطلالة نيل، تشطيب فاخر</p>
          </div>
          <div class="price">ج.م 2,100,000</div>
          <div class="tags"><span class="tag">للبيع</span><span class="tag">المعادي</span></div>
        </div>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?q=80&w=1000" alt="محل">
        <div class="card-content">
          <div>
            <h4>محل تجاري في وسط البلد</h4>
            <p>مساحة 120م، موقع استراتيجي</p>
          </div>
          <div class="price">ج.م 35,000 / شهر</div>
          <div class="tags"><span class="tag">للإيجار</span><span class="tag">وسط البلد</span></div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div>© 2025 M&L للعقارات — جميع الحقوق محفوظة</div>
    <div style="display:flex;gap:12px"><a href="#">الخصوصية</a><a href="#">الشروط</a></div>
  </footer>
</body>
</html>
