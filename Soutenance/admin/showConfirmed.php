<?php

include('../connect.php');

if(isset($_POST['showConfirmed'])){
    $select_all = $con->prepare("SELECT pc.confirmed_at AS confirmed_at, pc.product_id AS product_id, p.*, req.user_id AS req_user_id, req.username AS req_username, req.phone AS req_phone, req.wilaya_user AS req_wilaya, req.commune_user AS req_commune, donor.username AS donor_name, donor.phone AS donor_phone FROM products_confirmed pc INNER JOIN products p ON p.id = pc.product_id INNER JOIN users AS donor ON p.user_id = donor.user_id INNER JOIN users AS req ON pc.user_id_req = req.user_id");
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
        echo "<div class='device-card' id='device-card'>
      <h3>$don_name</h3>
      <p><strong>رقم المستفيد :</strong> $req_phone</p>
      <p><strong>العنوان :</strong> $req_commune ($req_wilaya)</p>
      <p><strong>رقم المتبرع :</strong> $donor_phone</p>
      <p><strong>العنوان :</strong> $donor_commune ($donor_wilaya)</p>
      <p><strong>تاريخ التأكيد :</strong> $confirmed_at</p>
    </div>";
    }
}elseif(isset($_POST['searchConfirmed'])){

    $search_confirmed = "%".$_POST['searchConfirmed']."%";  

    $select_all = $con->prepare("SELECT pc.confirmed_at AS confirmed_at, pc.product_id AS product_id, p.*, req.user_id AS req_user_id, req.username AS req_username, req.phone AS req_phone, req.wilaya_user AS req_wilaya, req.commune_user AS req_commune, donor.username AS donor_name, donor.phone AS donor_phone FROM products_confirmed pc INNER JOIN products p ON p.id = pc.product_id INNER JOIN users AS donor ON p.user_id = donor.user_id INNER JOIN users AS req ON pc.user_id_req = req.user_id WHERE p.don_name LIKE ? OR donor.phone LIKE ? OR req.phone LIKE ?");
    $select_all->bind_param("sss", $search_confirmed, $search_confirmed, $search_confirmed);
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
        echo "<div class='device-card' id='device-card'>
      <h3>$don_name</h3>
      <p><strong>رقم المستفيد :</strong> $req_phone</p>
      <p><strong>العنوان :</strong> $req_commune ($req_wilaya)</p>
      <p><strong>رقم المتبرع :</strong> $donor_phone</p>
      <p><strong>العنوان :</strong> $donor_commune ($donor_wilaya)</p>
      <p><strong>تاريخ التأكيد :</strong> $confirmed_at</p>
    </div>";
    }
}

?>