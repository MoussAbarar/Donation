<?php

include('./connect.php');
session_start();
if(!$_SESSION['user_id']){
  header('location: ./login.php');
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إضافة تبرع</title>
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
      <!--<a href="./demandes.php">طلبات التبرع</a>-->
      <?php if(isset($_SESSION['user_id'])){
        echo "<a href='./user/profile.php'>لوحة التحكم</a>
        <a href='./user/destroy_session.php'>تسجيل الخروج</a>";
      } 
      ?>
      
    </div>
  </nav>

  <header>
    <h1>اضافة طلب تبرع</h1>
  </header>

  <div class="container">
    <div class="signin-card">
      <h2>تفاصيل التبرع</h2>

      <form method="POST" enctype="multipart/form-data">
        <label for="title">ولاية المتبرع</label>
        <select id="wilaya_add" name="wilaya_add" required>
          <option disabled selected>اختر الولاية</option>
        </select>

        <label for="title">بلدية المتبرع</label>
        <select id="commune_add" name="commune_add" required>
          <option disabled selected>اختر البلدية</option>
        </select>

        <label for="description">وصف التبرع</label>
        <textarea id="description" name="description" rows="4" required></textarea>

        <label for="category">الفئة</label>
        <select id="category" name="category" required>
          <option disabled selected>اختر الفئة</option>
          <?php
          
          $select_cat = "select * from categories";
          $query_cat = mysqli_query($con, $select_cat);
          while($row_cat = mysqli_fetch_array($query_cat)){
            $id = $row_cat['id'];
            $categorie_name = $row_cat['categorie_name'];
            echo "<option value='$categorie_name'>$categorie_name</option>";
          }
          
          ?>

        </select>

        <label for="image">صورة التبرع</label>
        <input type="file" id="image_don" name="image" accept="image/*">

        <button type="submit" class="primary-btn" name="add_product">إضافة التبرع</button>
      </form>
    </div>
  </div>

  <footer>
    &copy; 2025 منصة التبرع بالمواد شبه الطبية - جميع الحقوق محفوظة
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./admin/assets/js/jquery.js"></script>
  <script>
  /* ------------- fetch wilayas ---------------- */

let data = [];

// تحميل الولايات
fetch('./Wilaya_Of_Algeria.json')
  .then(res => res.json())
  .then(wilayas => {
    data = wilayas;
    const wilayaAdd = document.getElementById('wilaya_add');
    wilayas.forEach(wilaya => {
      const option = document.createElement('option');
      option.value = wilaya.code;
      option.textContent = wilaya.ar_name;
      wilayaAdd.appendChild(option);
    });
  });

  /* ---------------- fetch communes ----------------- */

// عند تغيير الولاية
document.getElementById('wilaya_add').onchange = function () {
  fetchCommunes(this.value);
};

// تحميل البلديات حسب الولاية المختارة
function fetchCommunes(wilayaCode) {
  fetch('./communes.json')
    .then(resp => resp.json())
    .then(communes => {
      const communeAdd = document.getElementById('commune_add');
      
      // تنظيف الخيارات السابقة
      communeAdd.innerHTML = '';

      // تعبئة البلديات التي تنتمي للولاية المحددة
      communes.forEach(commune => {
        if (wilayaCode == commune.id_wilaya) {
          const option = document.createElement('option');
          option.value = commune.nom_ar;
          option.textContent = commune.nom_ar;
          communeAdd.appendChild(option);
        }
      });
    });
}</script>
</body>
</html>
