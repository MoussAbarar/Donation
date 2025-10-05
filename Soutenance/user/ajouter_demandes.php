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

  <!-- ملف CSS خارجي -->
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<body>

  <nav>
    <div><a href="../index.php"><img src="../assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
    <div class="nav-links">
      <a href="../index.php">الرئيسية</a>
      <a href="../donations.php">عرض التبرعات</a>
      <!--<a href="../demandes.php">طلبات التبرع</a>-->
      <a href="./profile.php" class="active">لوحة التحكم</a>
      <a id="destroy_session_button" type="button" data-bs-toggle="modal" data-bs-target="#destroyModal" href="">تسجيل الخروج</a>
    </div>
  </nav>

<div class="container-fluid">
  <div class="row">

    <!-- القائمة الجانبية -->
    <div class="col-md-3 col-lg-2 sidebar d-flex flex-column">
      <h4 class="text-center py-4">مرحبا <?php echo $user_name?></h4>
      <a href="./profile.php"><i class="bi bi-person-circle"></i> الحساب</a>
      <a href="./mes_dons.php"><i class="bi bi-box-seam"></i> تبرعاتي</a>
      <a href="./ajouter_dons.php"><i class="bi bi-plus-circle"></i> إضافة تبرع</a>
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
        <h3>اضافة طلب</h3>
      </div>

      <div class="profile-content">
        <div class="row">
          <section class="form-container">
    <form method="POST" enctype="multipart/form-data">

        <?php

if(isset($_POST['add_demande'])){
  if(isset($_POST['dem_name']) && isset($_POST['category']) && isset($_POST['dem_wilaya']) && isset($_POST['dem_commune']) && isset($_POST['etat']) && isset($_POST['description'])){
    $dem_name = $_POST['dem_name'];
    $category = $_POST['category'];
    $dem_wilaya = $_POST['dem_wilaya'];
    $dem_commune = $_POST['dem_commune'];
    $description = $_POST['description'];
    $etat = $_POST['etat'];
    

    if($dem_name != "" && $category != "" && $dem_wilaya != "" && $dem_commune != "" && $etat != ""){
      
      $insert = $con->prepare("INSERT INTO `demandes`(`dem_nom`, `categorie_id`, `dem_wilaya`, `dem_commune`, `status`, `description`, `user_id`) 
      VALUES (?,?,?,?,?,?,?)");
      $insert->bind_param("sissssi", $dem_name, $category, $dem_wilaya, $dem_commune, $etat, $description, $user_id);
      $success = $insert->execute();
      if($success){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
      <strong>نجاح! </strong> تم اضافة الطلب بنجاح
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
          <input type="text" id="dem_name" name="dem_name" placeholder="مثال: كرسي متحرك">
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
          <label for="wilaya_add">ولاية الطلب</label>
          <select id="wilaya_add" name="dem_wilaya" required>
            <option disabled selected>اختر الولاية</option>
          </select>
        </div>

        <div class="form-group">
          <label for="commune_add">بلدية الطلب</label>
          <select id="commune_add" name="dem_commune" required>
            <option disabled selected>اختر البلدية</option>
          </select>
        </div>

        <div class="form-group full">
          <label for="etat">حالة الطلب</label>
          <select id="etat" name="etat" required>
            <option disabled selected>حالة الطلب</option>
            <option>مستعجل</option>
            <option>عادي</option>
          </select>
        </div>

        <div class="form-group full">
          <label for="description">وصف التبرع (اختياري)</label>
          <textarea id="description" name="description" rows="4"></textarea>
        </div>

      </div>

      <button type="submit" class="primary-btn" name="add_demande">إضافة التبرع</button>
    </form>
  </section>
        </div>

        
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="../admin/assets/js/jquery.js"></script>
<script src="./assets/js/userScript.js"></script>
</body>
</html>
