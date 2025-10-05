
      
<?php

include('../connect.php');

if(isset($_POST['showDonations'])){

    $select_don = "SELECT c.categorie_name, p.*, u.* FROM products p INNER JOIN categories c ON p.category_id = c.id INNER JOIN users u ON p.user_id = u.user_id";
    $don_query = mysqli_query($con, $select_don);

    while($row = mysqli_fetch_array($don_query)){
    $category_name = $row['categorie_name'];
    $don_name = $row['don_name'];
    $wilaya = $row['wilaya_add'];
    $commune = $row['commune_add'];
    $status = $row['status'];
    $added_at = $row['added_at'];
    $username = $row['username'];
    $phone = $row['phone'];
    $wilaya_user = $row['wilaya_user'];
    $commune_user = $row['commune_user'];

    echo "<div class='donation-card'>
        <h3>$don_name</h3>
        <p>رقم المتبرع : $phone</p>
        <p>عنوان المتبرع : $commune_user ($wilaya_user)</p>
        <p>الحالة : $status</p>
      </div>";

    }

}elseif(isset($_POST['searchDonation'])){
    $search_donations = "%".$_POST['searchDonation']."%";
    $search = $con->prepare("SELECT c.categorie_name, p.*, u.* FROM products p INNER JOIN categories c ON p.category_id = c.id INNER JOIN users u ON p.user_id = u.user_id WHERE p.don_name LIKE ? OR u.phone LIKE ? OR u.username LIKE ?");
    $search->bind_param("sss", $search_donations, $search_donations, $search_donations);
    $search->execute();
    $res = $search->get_result();
    while($row = $res->fetch_assoc()){
        $category_name = $row['categorie_name'];
        $don_name = $row['don_name'];
        $wilaya = $row['wilaya_add'];
        $commune = $row['commune_add'];
        $status = $row['status'];
        $added_at = $row['added_at'];
        $username = $row['username'];
        $phone = $row['phone'];
        $wilaya_user = $row['wilaya_user'];
        $commune_user = $row['commune_user'];

        echo "<div class='donation-card'>
            <h3>$don_name</h3>
            <p>رقم المتبرع : $phone</p>
            <p>عنوان المتبرع : $commune_user ($wilaya_user)</p>
            <p>الحالة : $status</p>
          </div>";
    }
}



?> 