<?php

include('./connect.php');

function ShowAllDemandes(){
    global $con;

    $select = $con->prepare("SELECT demandes.*, categories.categorie_name, users.* FROM demandes INNER JOIN categories INNER JOIN users ON demandes.categorie_id = categories.id AND demandes.user_id = users.user_id");
    $select->execute();
    $result = $select->get_result();
    while($row = $result->fetch_assoc()){
        $category_name = $row['categorie_name'];
        $mat_name = $row['dem_nom'];
        $description = $row['description'];
        $name = $row['username'];
        $mobile = $row['phone'];
        $wilaya = $row['dem_wilaya'];
        $commune = $row['dem_commune'];
        $status = $row['status'];
        echo "<div class='donation-card'>
            <h5 class='mb-3'>$mat_name</h5>
            <p><strong>الفئات:</strong> $category_name</p>
            <p><strong>المكان:</strong> $commune ($wilaya)</p>
            <p><strong>الحالة:</strong> $status</p>
            <p><strong>الهاتف:</strong> $mobile</p>
            <p><strong>الوصف:</strong> $description</p>
            <button class='btn btn-donate'>تبرّع الآن</button>
        </div>";
    }
}

if(isset($_POST['showDemandes'])){
            
    ShowAllDemandes();
            
}

if(isset($_POST['categorySearch']) && isset($_POST['wilayaSearch'])){
    $searchCategory = $_POST['categorySearch'];
    $searchWilaya = $_POST['wilayaSearch'];
    if($searchCategory == "كل الفئات" && $searchWilaya == "كل الولايات"){
        ShowAllDemandes();
    }elseif($searchCategory == "كل الفئات" && $searchWilaya != "كل الولايات"){
        $select = $con->prepare("SELECT demandes.*, categories.categorie_name, users.* FROM demandes INNER JOIN categories ON demandes.categorie_id = categories.id INNER JOIN users ON demandes.user_id = users.user_id WHERE demandes.dem_wilaya = ? ");

        $select->bind_param("s", $searchWilaya);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $category_name = $row['categorie_name'];
            $mat_name = $row['dem_nom'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['dem_wilaya'];
            $commune = $row['dem_commune'];
            $status = $row['status'];
            echo "<div class='donation-card'>
                <h5 class='mb-3'>$mat_name</h5>
                <p><strong>الفئات:</strong> $category_name</p>
                <p><strong>المكان:</strong> $commune ($wilaya)</p>
                <p><strong>الحالة:</strong> $status</p>
                <p><strong>الهاتف:</strong> $mobile</p>
                <p><strong>الوصف:</strong> $description</p>
                <button class='btn btn-donate'>تبرّع الآن</button>
            </div>";
        }
    }elseif($searchCategory != "كل الفئات" && $searchWilaya == "كل الولايات"){
        $select = $con->prepare("SELECT demandes.*, categories.categorie_name, users.* FROM demandes INNER JOIN categories ON demandes.categorie_id = categories.id INNER JOIN users ON demandes.user_id = users.user_id WHERE categories.categorie_name = ? ");
        $select->bind_param("s", $searchCategory);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $category_name = $row['categorie_name'];
            $mat_name = $row['dem_nom'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['dem_wilaya'];
            $commune = $row['dem_commune'];
            $status = $row['status'];
            echo "<div class='donation-card'>
                <h5 class='mb-3'>$mat_name</h5>
                <p><strong>الفئات:</strong> $category_name</p>
                <p><strong>المكان:</strong> $commune ($wilaya)</p>
                <p><strong>الحالة:</strong> $status</p>
                <p><strong>الهاتف:</strong> $mobile</p>
                <p><strong>الوصف:</strong> $description</p>
                <button class='btn btn-donate'>تبرّع الآن</button>
            </div>";
        }
    }else{
        $select = $con->prepare("SELECT demandes.*, categories.categorie_name, users.* FROM demandes INNER JOIN categories ON demandes.categorie_id = categories.id INNER JOIN users ON demandes.user_id = users.user_id WHERE categories.categorie_name = ?  AND demandes.dem_wilaya = ?");
        $select->bind_param("ss", $searchCategory, $searchWilaya);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $category_name = $row['categorie_name'];
            $mat_name = $row['dem_nom'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['dem_wilaya'];
            $commune = $row['dem_commune'];
            $status = $row['status'];
            echo "<div class='donation-card'>
                <h5 class='mb-3'>$mat_name</h5>
                <p><strong>الفئات:</strong> $category_name</p>
                <p><strong>المكان:</strong> $commune ($wilaya)</p>
                <p><strong>الحالة:</strong> $status</p>
                <p><strong>الهاتف:</strong> $mobile</p>
                <p><strong>الوصف:</strong> $description</p>
                <button class='btn btn-donate'>تبرّع الآن</button>
            </div>";
        }
    }
}

?>