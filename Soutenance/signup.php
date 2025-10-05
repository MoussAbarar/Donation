<?php

include('./connect.php');

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إنشاء حساب</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div><a href="./index.php"><img src="./assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
    <div class="nav-links">
      <a href="index.php">الرئيسية</a>
      <a href="donations.php">عرض التبرعات</a>
      <a href="signup.php" class="active">التسجيل</a>
      <a href="login.php">تسجيل الدخول</a>
    </div>
  </nav>

  <header>
    <h1>إنشاء حساب جديد</h1>
  </header>

  <div class="container">
    <div class="signin-card">
      <h2>تسجيل حساب جديد</h2>
      

      <form method="post" class="form-grid">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" value="متبرع" required>

        <label for="name">رقم الهاتف </label>
        <input type="text" id="phone" name="phone" required onkeyup="PhoneValidation()" placeholder="مثال: 0676030263">

        <label for="wilaya_user">اختر الولاية</label>
          <select id="wilaya_user" name="wilaya_user" required>
            <option disabled selected>اختر الولاية</option>
        </select>

        <label for="commune_user">اختر البلدية</label>
          <select id="commune_user" name="commune_user" required>
            <option disabled selected>اختر البلدية</option>
        </select>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" required onkeyup="emailValidation()" placeholder="مثال: exemple@gmail.com">

        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password" required onkeyup="passwordValidation()" placeholder="على الأقل 8 أحرف و أعداد">

        <label for="confirm-password">تأكيد كلمة المرور</label>
        <input type="password" id="confirm-password" name="confirm-password" required onkeyup="confirmPasswordValidation()" placeholder="تأكيد كلمة المرور">

        <button class="primary-btn" name="create-account" onclick="createUserAccount(event)">إنشاء الحساب</button>
        <div class="mt-2 text-danger" role="alert" id="alert"></div>
      </form>

      <!--<div class="divider">أو</div>

      <button class="google-btn">
        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo">
        التسجيل عبر Google
      </button>-->

      <p class="register-link">لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
    </div>
  </div>

  <footer>
    &copy; 2025 منصة التبرع بالمواد شبه الطبية - جميع الحقوق محفوظة
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./admin/assets/js/jquery.js"></script>
  <script src="./assets/js/script.js"></script>

</body>
</html>
