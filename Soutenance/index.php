<?php

include('./connect.php');
session_start();

?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>الصفحة الرئيسية - تبرع بالمواد شبه الطبية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="./assets/css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div><a href="./index.php"><img src="./assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
    <div class="nav-links">
      <a href="index.php" class="active">الرئيسية</a>
      <a href="donations.php">عرض التبرعات</a>
      <!--<a href="./demandes.php">طلبات التبرع</a>-->
      <?php if(isset($_SESSION['user_id'])){
        echo "<a href='./user/profile.php'>لوحة التحكم</a>
        <a href='./user/destroy_session.php'>تسجيل الخروج</a>";
      }else{
        echo "<a href='login.php'>تسجيل الدخول</a>";
      } 
      ?>
      
    </div>
    <div class="menu-toggle">
      <i class='bx bx-menu'></i>
    </div>
  </nav>

  <section class="hero">
    <div class="desc">
        <h1>منصة التبرع بالمواد الشبه طبية</h1>
        <p>تبرع بالكراسي المتحركة، الأسرة الطبية، والعكازات لمساعدة من هم في حاجة. وساهم في تغيير حياة الآخرين</p>
        <button class="btn" onclick="window.location.href='./user/ajouter_dons.php'">تبرع الآن</button>
    </div>
    <div class="banner">
        
    </div>
    
  </section>

  <!-- Section features -->

  <section class="features">
    <div class="feature-box">
      <h3>سهولة الاستخدام</h3>
      <p>واجهة بسيطة وسهلة للتبرع أو طلب التبرعات.</p>
    </div>
    <div class="feature-box">
      <h3>موثوقية</h3>
      <p>نحن نتحقق من كل تبرع لضمان جودته وصلاحه للاستخدام.</p>
    </div>
    <div class="feature-box">
      <h3>دعم إنساني</h3>
      <p>ساعد من لا يستطيع الحصول على هذه الأدوات الطبية بسهولة.</p>
    </div>
  </section>

  <!-- About Section -->

<section class="about-section">
  <div class="container">
    <div class="about-grid">
      <div class="about-text">
        <h2>منصة <span>متبرع</span></h2>
        <p>
          "متبرع" هي منصة رقمية تابعة لجمعية <strong>دار الجمعيات</strong> الكائنة في بلدية
          <strong>بودواو</strong>، ولاية <strong>بومرداس</strong>. تهدف المنصة إلى تسهيل عمليات التبرع
          واستقبال المعدات الطبية والاجتماعية من طرف المتبرعين، وتوجيهها نحو من هم في حاجة ماسة لها.
        </p>
        <p>
          نحن نؤمن أن التكنولوجيا يمكن أن تساهم في العمل الخيري، لذلك أنشأنا هذه المنصة لتكون حلقة وصل بين
          الخيرين والجمعيات المحلية.
        </p>
      </div>
      <div class="about-image">
        <img src="./assets/images/images1.jpg" alt="منصة متبرع" />
      </div>
    </div>
  </div>
</section>

<!-- Equipements Section -->

<section class="equipments-section">
  <div class="container-equipement">
    <h2 class="section-title">المعدات المتوفّرة على المنصّة</h2>
    <div class="equipments-grid">
      <div class="equipment-card">
        <img src="./assets/images/banner.jpg" alt="كرسي متحرك">
        <h3>كرسي متحرك</h3>
        <p>كرسي مريح وسهل التنقل للحالات الخاصة.</p>
      </div>
      <div class="equipment-card">
        <img src="./assets/images/banner.jpg" alt="عكازات طبية">
        <h3>عكازات طبية</h3>
        <p>عكازات قوية وخفيفة مخصّصة للتنقل الآمن.</p>
      </div>
      <div class="equipment-card">
        <img src="./assets/images/banner.jpg" alt="سرير طبي">
        <h3>سرير طبي</h3>
        <p>سرير مخصص للحالات المرضية الحركية.</p>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->

<section class="contact-section">
  <div class="container-contact grid">
    <div class="contact-form">
      <h3>تواصل معنا</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="text" name="subject" placeholder="الموضوع" required>
        <textarea name="message" rows="5" placeholder="رسالتك" required></textarea>
        <button type="submit">إرسال</button>
      </form>
    </div>
    <div class="contact-info">
      <h3>معلومات التواصل</h3>
      <p><i class='bx bx-phone'></i> 0676-03-02-63</p>
      <p><i class='bx bxl-facebook'></i> <a href="https://www.facebook.com/sofiane.abarar.7" target="_blank">صفحتنا على فيسبوك</a></p>
      <p><i class='bx bx-map'></i> دار الجمعيات، بلدية بودواو، ولاية بومرداس</p>
<div style="width: 100%; height: 300px; margin-top: 10px;">
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3229.4327435400683!2d3.412548!3d36.741315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128fa56b21a7b5e5%3A0x8913d6103399a2e5!2z2KfZhNmF2YTZiNixINin2YTZhdi52KfYqQ!5e0!3m2!1sfr!2sdz!4v1697039224651!5m2!1sfr!2sdz"
    width="100%"
    height="100%"
    style="border:0; border-radius: 10px;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
    </div>
  </div>
</section>


  <footer>
    &copy; 2025 منصة التبرع بالمواد شبه الطبية - جميع الحقوق محفوظة
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./admin/assets/js/jquery.js"></script>
<script src="./assets/js/responsive.js"></script>
</body>
</html>
