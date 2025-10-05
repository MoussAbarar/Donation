<?php

include('../connect.php');
session_start();

if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
  
  $select = $con->prepare("SELECT * FROM users WHERE user_id = ?");
  $select->bind_param("s", $user_id);
  $select->execute();
  $result = $select->get_result();
  $info = $result->fetch_assoc();
  $user_name = $info['username'];
  $email = $info['email'];
  $phone = $info['phone'];
}else{
  header('location: ../login.php');
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>لوحة التحكم</title>

  <!-- Bootstrap RTL -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <!-- ملف CSS خارجي -->
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<body>

  <nav>
    <div><a href="../index.php"><img src="../assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
    <div class="side-toggle">
      <i class='bx bx-tachometer'></i>
    </div>
    <div class="nav-links">
      <a href="../index.php">الرئيسية</a>
      <a href="../donations.php">عرض التبرعات</a>
      <!--<a href="../demandes.php">طلبات التبرع</a>-->
      <a href="./profile.php" class="active">لوحة التحكم</a>
      <a id="destroy_session_button" type="button" data-bs-toggle="modal" data-bs-target="#destroyModal" href="">تسجيل الخروج</a>
    </div>
    <div class="menu-toggle">
      <i class='bx bx-menu'></i>
    </div>
  </nav>

<div class="container-fluid">
  <div class="row">

    <!-- القائمة الجانبية -->
    <div class="col-md-3 col-lg-2 sidebar d-flex flex-column">
      <h4 class="text-center py-4">مرحبا <?php echo $user_name?></h4>
      <a href="./profile.php"><i class="bi bi-person-circle"></i> الحساب</a>
      <a href="./mes_dons.php"><i class="bi bi-box-seam"></i> تبرعاتي</a>
      <a href="./ajouter_dons.php" class="active"><i class="bi bi-plus-circle"></i> إضافة تبرع</a>
      <a href="./confirmed_dons.php"><i class="bi bi-check-circle"> </i>تبرعاتي المؤكدة</a> 
      <a href="./confirmed_demandes.php"><i class="bi bi-check-circle"> </i>طلباتي المؤكدة</a>
      <!--<a href="./mes_demandes.php"><i class="bi bi-list-ul"> </i>طلباتي</a>
      <a href="./ajouter_demandes.php"><i class="bi bi-file-earmark-plus"> </i>اضافة طلب</a>-->
      <a href="./edit_profile.php"><i class="bi bi-pencil-square"></i> تعديل الحساب</a>
      <a id="destroy_session_button" type="button" data-bs-toggle="modal" data-bs-target="#destroyModal"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج</a>
    </div>

<!-- Modal -->
<div class="modal fade" id="destroyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">تأكيد الخروج</h5>
      </div>
      <div class="modal-body">
        هل تريد حقا تسجيل الخروج ؟
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">الغاء</button>
        <a href="./destroy_session.php" type="button" class="btn btn-danger">نعم</a>
      </div>
    </div>
  </div>
</div>

    <!-- المحتوى الرئيسي -->
    <div class="col-md-9 col-lg-10">
      <div class="profile-header">
        <h3>اضافة تبرع</h3>
      </div>

      <div class="profile-content">
        <div class="row">
          <section class="form-container">
    <form method="POST" enctype="multipart/form-data">

        <?php

if(isset($_POST['add_product'])){
  if(isset($_POST['don_name']) && isset($_POST['category']) && isset($_POST['wilaya_add']) && isset($_POST['commune_add']) && isset($_POST['description'])){
    $don_name = $_POST['don_name'];
    $category = $_POST['category'];
    $wilaya_add = $_POST['wilaya_add'];
    $commune_add = $_POST['commune_add'];
    $description = $_POST['description'];
    $status = "متوفر";

    if($don_name != "" && $category != "" && $wilaya_add != "" && $commune_add != ""){
      
      $insert = $con->prepare("INSERT INTO `products`(`don_name`, `category_id`, `wilaya_add`, `commune_add`, `description`, `user_id`, `status`) 
      VALUES (?,?,?,?,?,?, ?)");
      $insert->bind_param("sisssis", $don_name, $category, $wilaya_add, $commune_add, $description, $user_id, $status);
      $success = $insert->execute();
      if($success){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
      <strong>نجاح! </strong> تم اضافة التبرع بنجاح
      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>";
      }

    }else{
      echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <strong>خطأ</strong> يرجى ملئ الحقول الضرورية
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>";
    }
  }else{
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <strong>خطأ</strong> يرجى ملئ الحقول الضرورية
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>";
  }
}

?>

      <div class="form-grid">

        <div class="form-group full">
          <label for="category">اسم التبرع</label>
          <input type="text" id="don_name" name="don_name" placeholder="مثال: كرسي متحرك">
        </div>

        <div class="form-group full">
          <label for="category">الفئة</label>
          <select id="category" name="category" required>
            <option disabled selected>اختر الفئة</option>
            <?php
            
            $select_cat = $con->prepare("SELECT * FROM categories");
            $select_cat->execute();
            $result_cat = $select_cat->get_result();
            while($row = $result_cat->fetch_assoc()){
              $category_id = $row['id'];
              $categorie_name = $row['categorie_name'];
              echo "<option value='$category_id'>$categorie_name</option>";
            }

            ?>
          </select>
        </div>

        <div class="form-group">
          <label for="wilaya_add">ولاية المتبرع</label>
          <select id="wilaya_add" name="wilaya_add" required>
            <option disabled selected>اختر الولاية</option>
          </select>
        </div>

        <div class="form-group">
          <label for="commune_add">بلدية المتبرع</label>
          <select id="commune_add" name="commune_add" required>
            <option disabled selected>اختر البلدية</option>
          </select>
        </div>

        <div class="form-group full">
          <label for="description">وصف التبرع (اختياري)</label>
          <textarea id="description" name="description" rows="4"></textarea>
        </div>

      </div>

      <button type="submit" class="primary-btn" name="add_product">إضافة التبرع</button>
    </form>
  </section>
        </div>

        
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="../admin/assets/js/jquery.js"></script>
<script src="../assets/js/responsive.js"></script>
<script src="./assets/js/userScript.js"></script>
</body>
</html>
