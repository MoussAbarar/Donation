<?php

include('../connect.php');

?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إدارة الفئات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="./assets/css/style.css">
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
          <li><a href="./users_manip.php"> <i class='bx bxs-user'> </i>المستخدمين </a></li>
          <li><a href="categories.php" class="active"> <i class='bx bxs-category'></i>إدارة الفئات</a></li>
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
        <h3>إدارة الفئات</h3>
      </header>

      <section class="add-form">
        <h4>إضافة فئة جديدة</h4>
        <form method="POST">
          <input type="text" name="category_name" placeholder="اسم الفئة" id="category_name" autocomplete="off" required>
          <button onclick="AddCategorie()">إضافة</button>
        </form>
      </section>

      <!-- Confirm delete category -->

<!-- Modal -->
<div class="modal fade" id="dlt_category" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <h5 class="modal-title" id="exampleModalLabel">تأكيد حذف الفئة</h5>
        
      </div>
      <div class="modal-body">
        هل تريد حذف هذه الفئة؟
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">اغلاق</button>
        <button type="button" class="btn btn-danger" id="conf_delet_cat">تأكيد الحذف</button>
      </div>
    </div>
  </div>
</div>

      <!-- Edit Category -->

      <!-- Modal -->
<div class="modal fade" id="edit_category" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <h5 class="modal-title" id="exampleModalLabel">تعديل اسم الفئة</h5>
        
      </div>
      <div class="modal-body" id="grh">
        <div class="mb-3">
    <label for="editCategoryName" class="form-label">اسم الفئة</label>
    <input type="text" class="form-control" id="editCategoryName" autocomplete="off">
    <input type="text" class="form-control" id="hiddenID">
  </div>
    </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">اغلاق</button>
        <button type="button" class="btn btn-primary" id="edit_cat" onclick="EditCategory()">تعديل</button>
      </div>
    </div>
  </div>
</div>

      <section class="category-cards">
  <h4>الفئات الحالية</h4>
  <div class="cards-grid" id="cards-grid">

  </div>
</section>

    </main>
  </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="./assets/js/jquery.js"></script>
    <script src="./assets/js/admin_script.js"></script>
</body>
</html>
