<?php

include('../connect.php');

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة التحكم - أدمن</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="./assets/css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo">لوحة التحكم</h2>
      <nav>
        <ul>
          <li><a href="http://localhost/Soutenance/index.php">الذهاب الى الموقع</a></li>
          <li><a href="./dashboard.php"> <i class='bx bxs-home'> </i>الرئيسية </a></li>
          <li><a href="./users_manip.php" class="active"> <i class='bx bxs-user'> </i>المستخدمين </a></li>
          <li><a href="categories.php"> <i class='bx bxs-category'></i>إدارة الفئات</a></li>
          <li><a href="./adm_donation.php"><i class='bx bxs-donate-heart'></i>إدارة التبرعات</a></li>
          <li><a href="./products_ntf.php"><i class='bx bxs-bell-ring' ></i>إشعارات التبرع<strong class="ntf text-danger"></strong></a></li>
          <li><a href="./confirmed.php"><i class='bx bxs-check-circle'></i>الطلبات المؤكدة</a></li>
          <li><a href="#"><i class='bx bx-log-in-circle' ></i>تسجيل الخروج</a></li>
        </ul>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="topbar">
        <h3>المستخدمين</h3>
      </header>

     <div class="admin-users" id="admin_users">
      <div class="user-card">
        <h5>اسم المستخدم : أبرار</h5>
        <p>البريد الالكتروني : </p>
        <p>الهاتف : </p>
        <p>العنوان : </p>
        <p>وقت انشاء الحساب : </p>
        <button class="btn-ban">حظر</button>
      </div>

     </div>

    </main>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./assets/js/jquery.js"></script>
<script src="./assets/js/admin_script.js"></script>
</body>
</html>


