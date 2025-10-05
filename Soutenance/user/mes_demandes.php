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
        <h3>طلباتي</h3>
      </div>

      <section class="demandes-section">
      <div class="demandes-grid">
        <?php
        
          $select = $con->prepare("SELECT demandes.*, categories.categorie_name FROM demandes INNER JOIN categories ON demandes.categorie_id = categories.id AND demandes.user_id = ?");
          $select->bind_param("i", $user_id);
          $select->execute();
          $result = $select->get_result();
          while($row = $result->fetch_assoc()){
            $category = $row['categorie_name'];
            $nom = $row['dem_nom'];
            $commune = $row['dem_commune'];
            $wilaya = $row['dem_wilaya'];
            $added_at = $row['created_at'];

            echo "<div class='demande-card'>
          <div class='demande-header'>
            <span class='demande-category'> $category</span>
            <span class='demande-status status-pending'>قيد الانتظار</span>
          </div>
          <h3 class='demande-title'> $nom</h3>
          <p class='demande-location'> $commune ($wilaya)</p>
          <p class='demande-date'>تاريخ الطلب: $added_at</p>
          <button class='details-btn'>تأكيد الاستلام</button>
        </div>";
          }

        
        ?>
    
  </div>
</section>

    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="../assets/js/responsive.js"></script>
</body>
</html>
