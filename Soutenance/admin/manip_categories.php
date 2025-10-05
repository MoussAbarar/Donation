<?php

include('../connect.php');

if(isset($_POST['showCategories'])){
    $select = "select * from categories";
    $query = mysqli_query($con, $select);
    while($row = mysqli_fetch_array($query)){
        $id = $row['id'];
        $categorie_name = $row['categorie_name'];

        echo "<div class='cat-card'>
      <p>$categorie_name</p>
      <div class='card-actions'>
        <button class='edit-btn' onclick='getEditCategoryInfo($id)'>تعديل</button>
        <button class='delete-btn' onclick='ConfirmDeleteCategory($id)'>حذف</button>
      </div>
    </div>";
    }
}

if(isset($_POST['categorieName'])){
    $categorie_name = $_POST['categorieName'];
    if($categorie_name != ""){
        $insert_categorie = "INSERT INTO `categories`(`categorie_name`) VALUES ('$categorie_name')";
        $query_categorie = mysqli_query($con, $insert_categorie);
        if($query_categorie){
            echo "تمت اضافة الفئة بنجاح ";
        }
    }else{
        echo "يرجى اضافة اسم الفئة";
    }
}

if(isset($_POST['DeleteID'])){

    $DeleteID = $_POST['DeleteID'];

    $delete = "delete from categories where id=$DeleteID";
    $query_delete = mysqli_query($con, $delete);
}

if(isset($_POST['catID'])){
    $catID = $_POST['catID'];
    $select = "select * from categories where id=$catID";
    $query = mysqli_query($con, $select);
    $row = mysqli_fetch_array($query);

    $data = json_encode($row);

    echo $data;
}

if(isset($_POST['HiddenId']) && isset($_POST['editCategoryName'])){
    if($_POST['editCategoryName'] != ""){
        $id = $_POST['HiddenId'];
        $category_name = $_POST['editCategoryName'];

        $edit = "UPDATE `categories` SET `categorie_name`='$category_name' WHERE id=$id";
        $query = mysqli_query($con, $edit);

    }
}

?>