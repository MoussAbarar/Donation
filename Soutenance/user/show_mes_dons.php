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

if(isset($_POST['showMesDons'])){
    $stmt = $con->prepare("SELECT products.*, categories.categorie_name FROM products INNER JOIN categories 
                                ON products.category_id = categories.id WHERE products.user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while($row = $res->fetch_assoc()){
            $product_id = $row['id'];
          $don_name = $row['don_name'];
          $category_name = $row['categorie_name'];
          $wilaya = $row['wilaya_add'];
          $commune = $row['commune_add'];
          $date = $row['added_at'];
          $status = $row['status'];
          echo "<div class='donation-card'>
          <h2><strong>الفئة : $category_name</strong></h2>
        <h2>$don_name</h2>
        <p class='city-date'>$commune - ($wilaya)</p>
        <p class='city-date'>$date</p>
        <p class='status approved'>$status</p>
        <div class='card-actions'>
          <button class='edit-btn' onclick='getData($product_id)'>تعديل</button>
          <button class='delete-btn' onclick='confirmDeleteDons($product_id)'>حذف</button>
        </div>
      </div>";
        }
}

?>