<?php

include('../connect.php');

if(isset($_POST['deleteID'])){
    $deleteID = $_POST['deleteID'];
    $delete_stmt = $con->prepare("DELETE FROM products WHERE id = ?");
    $delete_stmt->bind_param("i", $deleteID);
    $delete_stmt->execute();
}

?>