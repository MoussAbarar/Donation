<?php

include('../connect.php');
session_start();

if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
  
  $select = $con->prepare("SELECT * FROM users WHERE user_id = ?");
  $select->bind_param("i", $user_id);
  $select->execute();
  $result = $select->get_result();
  $info = $result->fetch_assoc();
  $user_name = $info['username'];
  $email = $info['email'];
  $phone = $info['phone'];
  $commune_user = $info['commune_user'];
  $wilaya_user = $info['wilaya_user'];

  $don_select = $con->prepare("SELECT * FROM products WHERE user_id = ?");
  $don_select->bind_param("i", $user_id);
  $don_select->execute();
  $response = $don_select->get_result();
  $count = $response->num_rows;

  $select_confirmed = $con->prepare("SELECT pc.*, p.* FROM products_confirmed pc INNER JOIN products p ON pc.product_id = p.id WHERE p.user_id = ?");
  $select_confirmed->bind_param("i", $user_id);
  $select_confirmed->execute();
  $response_confirmed = $select_confirmed->get_result();
  $count_confirmed = $response_confirmed->num_rows;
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
    <div class="nav-img"><a href="../index.php"><img src="../assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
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
      <a href="./profile.php" class="active"><i class="bi bi-person-circle"></i> الحساب</a>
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
        <h3>لوحة التحكم</h3>
      </div>

      <div class="profile-content">
        <div class="row">
          <!-- معلومات الحساب -->
          <div class="col-md-6">
            <div class="card shadow-sm mb-4">
              <div class="card-body">
                <h3 class="card-title">بيانات الحساب</h3>
                <p><strong>الاسم: </strong> <?php  echo $user_name?></p>
                <p><strong>البريد الإلكتروني: </strong> <?php echo $email?></p>
                <p><strong>رقم الهاتف:</strong> <?php  echo $phone?></p>
                <p><strong> العنوان: </strong> <?php  echo $commune_user . " ($wilaya_user)"?></p>
              </div>
            </div>
          </div>

          <!-- تبرعاتي -->
          <div class="col-md-6">
            <div class="card shadow-sm mb-4">
              <div class="card-body">
                <h3 class="card-title">تبرعاتي</h3>
                <p>عدد التبرعات التي قدمتها: <strong><?php echo $count ?></strong></p>
                <a href="./mes_dons.php" class="btn btn-primary btn-sm mb-3">عرض التبرعات</a>
                <p>تبرعاتي المؤكدة : <strong><?php echo $count_confirmed ?></strong></p>
                <a href="./confirmed_dons.php" class="btn btn-primary btn-sm">عرض التبرعات المؤكدة</a>
              </div>
            </div>
          </div>
        </div>

        <!-- يمكنك إضافة أقسام إضافية هنا -->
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
