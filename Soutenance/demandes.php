<?php

include('./connect.php');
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
  header('location: ./login.php');
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض التبرعات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/css/donations.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

      <style>

    .donations-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

    .donation-card {
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .donation-card h5 {
      color: #4A90E2;
      margin-bottom: 10px;
    }

    .btn-donate {
      background-color: #4A90E2;
      color: #fff;
      border: none;
      margin-top: 15px;
    }

    .btn-donate:hover {
      background-color: #3c7ccc;
      color: #fff;
    }
  </style>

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
            }else{
                echo "<a href='login.php'>تسجيل الدخول</a>";
            } 
            ?>
        </div>
    </nav>

    <header>
        <h1>طلبات التبرع الحالية</h1>
    </header>

    <div class="container my-5">
      <form class="row g-3 align-items-end mb-5">

            <div class="col-md-6">
            <label for="category" class="form-label">اختر الفئة</label>
            <select class="form-select" id="category_donation" name="category" oninput="searchDemandes()">
                <option value="كل الفئات" selected>كل الفئات</option>
                <?php
                
                    $select = "SELECT * FROM categories";
                    $query = mysqli_query($con, $select);
                    while($row = mysqli_fetch_array($query)){
                        $category_id = $row['id'];
                        $category_name = $row['categorie_name'];
                        echo "<option value='$category_name'>$category_name</option>";
                    }
                
                ?>
                
            </select>
        </div>
        <div class="col-md-6">
            <label for="wilaya_donation" class="form-label">اختر الولاية</label>
            <select class="form-select" id="wilaya_donation" name="wilaya" oninput="searchDemandes()">
                <option value="كل الولايات" selected>كل الولايات</option>
                
            </select>
        </div>
</form>
  <!-- الشبكة -->
  <div class="donations-grid" id="demandesGrid">

    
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
