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
          <li><a href="./dashboard.php" class="active"> <i class='bx bxs-home'> </i>الرئيسية </a></li>
          <li><a href="./users_manip.php"> <i class='bx bxs-user'> </i>المستخدمين </a></li>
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
        <h3>مرحبًا بك في لوحة التحكم</h3>
      </header>

      <section class="cards">
        <?php
        
        $select_products = "select * from products";
        $product_query = mysqli_query($con, $select_products);
        $num_products = mysqli_num_rows($product_query);
        
        ?>
        <div class="card">
          <h4>عدد التبرعات</h4>
          <p><?php echo $num_products ?></p>
        </div>
        <?php
        
        $select_users = "select * from users";
        $users_query = mysqli_query($con, $select_users);
        $num_users = mysqli_num_rows($users_query);

        ?>
        <div class="card">
          <h4>عدد المستخدمين</h4>
          <p><?php echo $num_users ?></p>
        </div>
        <?php 
        
        $select_confirmed = "select * from products_confirmed";
        $confirmed_query = mysqli_query($con, $select_confirmed);
        $num_confirmed = mysqli_num_rows($confirmed_query);
        
        ?>
        <div class="card">
          <h4>طلبات مؤكدة</h4>
          <p><?php echo $num_confirmed ?></p>
        </div>
      </section>

      <section class="content">
        
      </section>
    </main>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./assets/js/jquery.js"></script>
<script src="./assets/js/admin_script.js"></script>
</body>
</html>
