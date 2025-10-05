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


if(isset($_POST['showDemandes'])){
    
    $select_all = $con->prepare("SELECT pc.confirmed_at AS confirmed_at, pc.product_id AS product_id, p.*, req.user_id AS req_user_id, req.username AS req_username, req.phone AS req_phone, req.wilaya_user AS req_wilaya, req.commune_user AS req_commune, donor.username AS donor_name, donor.phone AS donor_phone FROM products_confirmed pc INNER JOIN products p ON p.id = pc.product_id INNER JOIN users AS donor ON p.user_id = donor.user_id INNER JOIN users AS req ON pc.user_id_req = req.user_id WHERE pc.user_id_req = ?");
    $select_all->bind_param("i", $user_id);
    $select_all->execute();
    $result = $select_all->get_result();
    while($row = $result->fetch_assoc()){
    $don_name = $row['don_name'];
    $req_phone = $row['req_phone'];
    $req_wilaya = $row['req_wilaya'];
    $req_commune = $row['req_commune'];
    $donor_phone = $row['donor_phone'];
    $donor_wilaya = $row['wilaya_add'];
    $donor_commune = $row['commune_add'];
    $confirmed_at = $row['confirmed_at'];

    echo "<div class='donation-card'>
                        <h2>$don_name</h2>
                        <p class='city-date'>تاريخ التأكيد : $confirmed_at</p>
                        <p class='city-date'>رقم المتبرع : $donor_phone</p>
                        <p class='city-date'>العنوان : $donor_commune ($donor_wilaya)</p>
                    </div>";

    }
}

?>