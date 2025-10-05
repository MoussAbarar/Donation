<?php

include('./connect.php');
session_start();
if(isset($_POST['emailLog']) && isset($_POST['passwordLog'])){
  $email = $_POST['emailLog'];
  $password = $_POST['passwordLog'];
  if($email != "" && $password != ""){
    $select = $con->prepare("SELECT * FROM users WHERE email = ?");
    $select->bind_param("s", $email);
    $select->execute();
    $result = $select->get_result();
    if($result->num_rows === 1){
      $user = $result->fetch_assoc();
      $pass = $user['password'];
      if(password_verify($password, $pass)){
        $_SESSION['user_id'] = $user['user_id'];
        $data = json_encode(['status' => true, 'message' => '']);
        echo $data;
        exit;
      }else{
        $data = json_encode(['status' => false, 'message' => 'كلمة المرور أو البريد الالكتروني خاطئين']);
        echo $data;
        exit;
      }
    }else{
        $data = json_encode(['status' => false, 'message' => 'كلمة المرور أو البريد الالكتروني خاطئين']);
        echo $data;
        exit;
    }
  }else{
    $data = json_encode(['status' => false, 'message' => 'يرجى ادخال البريد الالكتروني و كلمة المرور']);
    echo $data;
    exit;
  }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div><a href="./index.php"><img src="./assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
    <div class="nav-links">
      <a href="index.php">الرئيسية</a>
      <a href="donations.php">عرض التبرعات</a>
      <!--<a href="./demandes.php">طلبات التبرع</a>-->
      <a href="login.php" class="active">تسجيل الدخول</a>
    </div>
  </nav>

  <header>
    <h1>تسجيل الدخول في المنصة</h1>
  </header>

  <div class="container">
    <div class="signin-card">
      <h2>تسجيل الدخول</h2>

      <form>
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email_log" name="email_log" required>

        <label for="password">كلمة المرور</label>
        <input type="password" id="password_log" name="password_log" required>

        <button class="primary-btn" onclick="login(event)">دخول</button>
        <div class="mt-2 text-danger" role="alert" id="alert"></div>
      </form>

      <!--<div class="divider">أو</div>

      <button class="google-btn">
        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo">
        التسجيل عبر Google
      </button>-->

      <p class="register-link">ليس لديك حساب؟ <a href="signup.php">إنشاء حساب</a></p>
    </div>
  </div>

  <footer>
    &copy; 2025 منصة التبرع بالمواد شبه الطبية - جميع الحقوق محفوظة
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="./admin/assets/js/jquery.js"></script>
  <script src="./assets/js/script.js"></script>
</body>
</html>
