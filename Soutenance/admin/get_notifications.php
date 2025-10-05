<?php

include('../connect.php');

if(isset($_POST['ntf'])){
    $select = $con->prepare("SELECT * FROM products_notifications");
    $select->execute();
    $result = $select->get_result();
    $num_rows = $result->num_rows;
    if($num_rows > 0){
        echo $num_rows;
    }
    
}

?>