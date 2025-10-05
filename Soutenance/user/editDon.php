<?php

include('../connect.php');

if(isset($_POST['ID']) && isset($_POST['donname'])){
    $id = $_POST['ID'];
    $DonName = $_POST['donname'];

    $update = $con->prepare("UPDATE `products` SET `don_name` = ? WHERE id = ?");
    $update->bind_param("si", $DonName, $id);
    $update->execute();
}

?>