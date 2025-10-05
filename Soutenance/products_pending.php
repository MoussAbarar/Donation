<?php

include('./connect.php');
session_start();
$user_id_req = $_SESSION['user_id'];

if(isset($_POST['productID'])){
    $product_id = $_POST['productID'];
    $date = date("Y/m/d");
    

    $insert = $con->prepare("INSERT INTO `products_notifications`(`products_id`,`user_id_req`, created_at) VALUES (?,?,?)");
    $insert->bind_param("iis",$product_id, $user_id_req, $date);
    $success = $insert->execute();
    if($success){
        echo "تم ارسال طلبك بنجاح... سنتواصل معك في أقرب وقت ممكن";
    }
    
}

?>