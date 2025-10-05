<?php

include('./connect.php');

function ShowProducts(){
    global $con;
    $status = "متوفر";

    $select = $con->prepare("SELECT products.*, categories.categorie_name, users.* FROM products INNER JOIN categories INNER JOIN users ON products.category_id = categories.id AND products.user_id = users.user_id WHERE products.status = ?");
    $select->bind_param("s", $status);
    $select->execute();
    $result = $select->get_result();
    while($row = $result->fetch_assoc()){
        $product_id = $row['id'];
        $user_id = $row['user_id'];
        $category_name = $row['categorie_name'];
        $don_name = $row['don_name'];
        $description = $row['description'];
        $name = $row['username'];
        $mobile = $row['phone'];
        $wilaya = $row['wilaya_add'];
        $commune = $row['commune_add'];
        echo "<div class='donation-card'>
        <div class='donation-info'>
            <h3 class='mb-3'>$don_name</h3>
            <p class='category'>الفئة : $category_name</p>
            <p class='description'>رقم الهاتف : $mobile</p>
            <p class='description'> المكان : $commune ($wilaya)</p>
            <p class='description'>الوصف : $description</p>
            <button class='details-btn' onclick='AddProductsPending($product_id)'>أطلب الان</button>
        </div>
    </div>";
    }
}

if(isset($_POST['show'])){
            
    ShowProducts();
            
}

if(isset($_POST['searchCategory']) && isset($_POST['searchWilaya'])){
    $searchCategory = $_POST['searchCategory'];
    $searchWilaya = $_POST['searchWilaya'];
    if($searchCategory == "كل الفئات" && $searchWilaya == "كل الولايات"){
        ShowProducts();
    }elseif($searchCategory == "كل الفئات" && $searchWilaya != "كل الولايات"){
        $select = $con->prepare("SELECT products.*, categories.categorie_name, users.* FROM products INNER JOIN categories ON products.category_id = categories.id INNER JOIN users ON products.user_id = users.user_id WHERE products.wilaya_add = ? AND products.satatus = ?");
        $status = "متوفر";
        $select->bind_param("ss", $searchWilaya, $status);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $product_id = $row['id'];
            $user_id = $row['user_id'];            
            $category_name = $row['categorie_name'];
            $don_name = $row['don_name'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['wilaya_add'];
            $commune = $row['commune_add'];
            echo "<div class='donation-card'>
            <div class='donation-info'>
                <h3 class='mb-3'>$don_name</h3>
                <p class='category'>الفئة : $category_name</p>
                <p class='description'>رقم الهاتف : $mobile</p>
                <p class='description'> المكان : $commune ($wilaya)</p>
                <p class='description'>الوصف : $description</p>
                <button class='details-btn' onclick='AddProductsPending($product_id)'>أطلب الان</button>
            </div>
        </div>";
        }
    }elseif($searchCategory != "كل الفئات" && $searchWilaya == "كل الولايات"){
        $select = $con->prepare("SELECT products.*, categories.categorie_name, users.* FROM products INNER JOIN categories ON products.category_id = categories.id INNER JOIN users ON products.user_id = users.user_id WHERE categories.categorie_name = ? AND products.status = ?");
        $status = "متوفر";
        $select->bind_param("ss", $searchCategory, $status);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $product_id = $row['id'];
            $user_id = $row['user_id'];
            $category_name = $row['categorie_name'];
            $don_name = $row['don_name'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['wilaya_add'];
            $commune = $row['commune_add'];
            echo "<div class='donation-card'>
            <div class='donation-info'>
                <h3 class='mb-3'>$don_name</h3>
                <p class='category'>الفئة : $category_name</p>
                <p class='description'>رقم الهاتف : $mobile</p>
                <p class='description'> المكان : $commune ($wilaya)</p>
                <p class='description'>الوصف : $description</p>
                <button class='details-btn' onclick='AddProductsPending($product_id)'>أطلب الان</button>
            </div>
        </div>";
    }
    }else{
        $select = $con->prepare("SELECT products.*, categories.categorie_name, users.* FROM products INNER JOIN categories ON products.category_id = categories.id INNER JOIN users ON products.user_id = users.user_id WHERE categories.categorie_name = ?  AND products.wilaya_add = ? AND products.status = ?");
        $status = "متوفر";
        $select->bind_param("sss", $searchCategory, $searchWilaya, $status);
        $select->execute();
        $res = $select->get_result();
        while($row = $res->fetch_assoc()){
            $product_id = $row['id'];
            $user_id = $row['user_id'];
            $category_name = $row['categorie_name'];
            $don_name = $row['don_name'];
            $description = $row['description'];
            $name = $row['username'];
            $mobile = $row['phone'];
            $wilaya = $row['wilaya_add'];
            $commune = $row['commune_add'];
            echo "<div class='donation-card'>
            <div class='donation-info'>
                <h3 class='mb-3'>$don_name</h3>
                <p class='category'>الفئة : $category_name</p>
                <p class='description'>رقم الهاتف : $mobile</p>
                <p class='description'> المكان : $commune ($wilaya)</p>
                <p class='description'>الوصف : $description</p>
                <button class='details-btn' onclick='AddProductsPending($product_id)'>أطلب الان</button>
            </div>
        </div>";
    }
    }
}

?>