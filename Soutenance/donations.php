<?php

include('./connect.php');
session_start();
if(!isset($_SESSION['user_id'])){
    header('location: ./login.php');
}

?>

<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>عرض التبرعات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/css/donations.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<style>
</style>
<body>
    <nav>
        <div><a href="./index.php"><img src="./assets/images/ChatGPT Image 11 juin 2025, 01_37_37.png" alt="" srcset=""></a></div>
            <div class="nav-links">
            <a href="index.php">الرئيسية</a>
            <a href="donations.php" class="active">عرض التبرعات</a>
            <!--<a href="./demandes.php">طلبات التبرع</a>-->
            <?php if(isset($_SESSION['user_id'])){
                echo "<a href='./user/profile.php'>لوحة التحكم</a>
                <a href='./user/destroy_session.php'>تسجيل الخروج</a>";
            }else{
                echo "<a href='login.php'>تسجيل الدخول</a>";
            } 
            ?>
        </div>
        <div class="menu-toggle">
            <i class='bx bx-menu'></i>
        </div>
    </nav>

    <header>
        <h1>التبرعات المتاحة</h1>
    </header>

    <div class="container my-4">
    <form class="row g-3 align-items-end" id="filterForm">
        
        <div class="col-md-6">
            <label for="category" class="form-label">اختر الفئة</label>
            <select class="form-select" id="category_donation" name="category" oninput="donationsCategorySearch()">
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
            <select class="form-select" id="wilaya_donation" name="wilaya" oninput="donationsCategorySearch()">
                <option value="كل الولايات" selected>كل الولايات</option>
                
            </select>
        </div>
        
    </form>
</div>


    <section class="donations-section">
        <div class="donations-grid" id="donationsGrid">

            
        </div>
    </section>

    <footer>
        &copy; 2025 منصة التبرع بالمواد شبه الطبية - جميع الحقوق محفوظة
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="./admin/assets/js/jquery.js"></script>
    <script src="./assets/js/responsive.js"></script>
    <script src="./assets/js/script.js"></script>
</body>
</html>
