<?php

include('../connect.php');

if(isset($_POST['dataID'])){
    $data_id = $_POST['dataID'];
    $select = $con->prepare("SELECT products.*, categories.categorie_name FROM products INNER JOIN categories 
                                ON products.category_id = categories.id WHERE products.id = ?");
    $select->bind_param("i", $data_id);
    $select->execute();
    $result = $select->get_result();
    $row = $result->fetch_assoc();
    $data = json_encode($row);
    echo $data;
}

?>