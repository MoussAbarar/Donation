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
          <li><a href="./users_manip.php"> <i class='bx bxs-user'> </i>المستخدمين </a></li>
          <li><a href="categories.php"> <i class='bx bxs-category'></i>إدارة الفئات</a></li>
          <li><a href="./adm_donation.php"><i class='bx bxs-donate-heart'></i>إدارة التبرعات</a></li>
          <li><a href="./products_ntf.php" class="active"><i class='bx bxs-bell-ring' ></i>إشعارات التبرع<strong class="ntf text-danger"></strong></a></li>
          <li><a href="./confirmed.php"><i class='bx bxs-check-circle'></i>الطلبات المؤكدة</a></li>
          <li><a href="#"><i class='bx bx-log-in-circle' ></i>تسجيل الخروج</a></li>
        </ul>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="topbar">
        <h3>إشعارات التبرع</h3>
      </header>

       <div class="notification-list">
        
        <?php
        
        $select = $con->prepare("SELECT pn.created_at AS demanded_at, pn.products_id AS products_id, p.*, req.user_id AS req_user_id, req.username AS req_username, req.phone AS req_phone, req.wilaya_user AS req_wilaya, req.commune_user AS req_commune, donor.username AS donor_name, donor.phone AS donor_phone FROM products_notifications pn INNER JOIN products p ON p.id = pn.products_id INNER JOIN users AS donor ON p.user_id = donor.user_id INNER JOIN users AS req ON pn.user_id_req = req.user_id");
        $select->execute();
        $result = $select->get_result();
        $num_ntf = $result->num_rows;
        if($num_ntf == 0){
          echo "<h2 class='text-center text-danger mt-5'>لا توجد أي اشعارات تبرع</h2>";
        }else{
        while($row = $result->fetch_assoc()){
          $products_id = $row['products_id'];
          $req_user_id = $row['req_user_id'];
          $don_name = $row['don_name'];
          $commune = $row['commune_add'];
          $wilaya = $row['wilaya_add'];
          $req_username = $row['req_username'];
          $demanded_at = $row['demanded_at'];
          $req_phone = $row['req_phone'];
          $donor_phone = $row['donor_phone'];
          $req_wilaya = $row['req_wilaya'];
          $req_commune = $row['req_commune'];
          

          echo "<form method='POST'><div class='notification-card'>
  <div class='notification-content'>
    <div class='notification-header'>
      <span class='notif-icon'>🔔</span>
      طلب تبرع : <strong>$don_name</strong>
    </div>
    <div class='notification-body'>
      <p>
        رقم صاحب الطلب : $req_phone </br>
        العنوان : $req_commune ($req_wilaya)</br>
        رقم صاحب التبرع : $donor_phone </br>
        عنوان المتبرع : $commune ($wilaya)
      </p>
    </div>
  </div>
  <div class='notification-time'>
    <small>$demanded_at</small>
    <div class='actions'>
          <button class='btn btn-sm btn-outline-primary' type='submit' name='cnf_product'>إتمام الطلب</button>
      </div>
  </div>
</div></form>";
        }
        }
        
        ?>

    </div>

    </main>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./assets/js/jquery.js"></script>
<script src="./assets/js/admin_script.js"></script>
</body>
</html>

<?php

if(isset($_POST['cnf_product'])){
  $cnf_date = date("Y/m/d");
  $insert = $con->prepare("INSERT INTO `products_confirmed`(`product_id`, `user_id_req`, `demanded_at`, `confirmed_at`) VALUES (?,?,?,?)");
  $insert->bind_param("iiss", $products_id, $req_user_id, $demanded_at, $cnf_date);
  $insert->execute();
  if($insert){
    $delete = $con->prepare("DELETE FROM `products_notifications` WHERE products_id=? AND user_id_req=?");
    $delete->bind_param("ii", $products_id, $req_user_id);
    $delete->execute();
    if($delete){
      $status = "قيد الاستعمال";
      $change_status = $con->prepare("UPDATE `products` SET `status`= ? WHERE id = ?");
      $change_status->bind_param("si", $status, $products_id);
      $change_status->execute();
      if($change_status){
        header('location: confirmed.php');
      }
      
    }
    
  }
}

?>

