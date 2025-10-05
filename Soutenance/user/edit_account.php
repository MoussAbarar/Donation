<?php

include('../connect.php');

if(isset($_POST['editID']) && isset($_POST['newName']) && isset($_POST['newMail']) && isset($_POST['newPhone']) && isset($_POST['newPassword']) && isset($_POST['oldPassword'])){
    $id = $_POST['editID'];
    $new_name = $_POST['newName'];
    $new_mail = $_POST['newMail'];
    $new_phone = $_POST['newPhone'];
    $new_password = $_POST['newPassword'];
    $old_password = $_POST['oldPassword'];

    if($new_name != "" && $new_mail != "" && $new_phone != "" && $new_password != "" && $old_password != ""){
        if(preg_match('/^0\d{9}$/', $new_phone) && filter_var($new_mail, FILTER_VALIDATE_EMAIL) && strlen($new_password) > 8 && preg_match('/^(?=.*[a-zA-Z])(?=.*\d).+$/', $new_password) && strlen($old_password) > 8 && preg_match('/^(?=.*[a-zA-Z])(?=.*\d).+$/', $old_password)){
            $select = $con->prepare("SELECT * FROM users WHERE user_id = ?");
            $select->bind_param("i", $id);
            $select->execute();
            $res = $select->get_result();

            $row = $res->fetch_assoc();
            $pass = $row['password'];
            if(password_verify($old_password, $pass)){
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $edit = $con->prepare("UPDATE `users` SET `username`=?, `phone`=?, `email`=? ,`password`=? WHERE user_id = ?");
                $edit->bind_param("ssssi", $new_name, $new_phone, $new_mail, $password_hash, $id);
                $edit->execute();
                if($edit){
                    echo "تم تغيير المعلومات بنجاح";
                }else{
                    echo "فشل في تغيير المعلومات";
                }
            }else{
                echo "يرجى التأكد من كلمة المرور";
            }
        }else{
            echo "يرجي التحقق من المعلومات المدخلة";
        }
    }else{
        echo "يرجي التحقق من المعلومات المدخلة";
    }
}