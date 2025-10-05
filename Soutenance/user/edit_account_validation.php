<?php

include('../connect.php');

if(isset($_POST['phone'])){
    $phone = $_POST['phone'];

    if(!preg_match('/^0\d{9}$/', $phone)){
        $data = json_encode(['status' => false, 'message' => "يرجى ادخال رقم صحيح"]);
        echo $data;
        exit;
    }else{
        $data = json_encode(['status' => true, 'message' => " "]);
        echo $data;
        exit;
    }
}

if(isset($_POST['email'])){
    $email = $_POST['email'];
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $data = json_encode(['status' => false, 'message' => 'يرجى ادخال ايمايل صحيح']);
        echo $data;
        exit;
    }else{
        $data = json_encode(['status' => true, 'message' => 'صحيح']);
        echo $data;
        exit;
    }
}

if(isset($_POST['password'])){
    $password = $_POST['password'];
    if(strlen($password) > 8 && preg_match('/^(?=.*[a-zA-Z])(?=.*\d).+$/', $password)){
        $data = json_encode(['status' => true, 'message' => 'صحيحة']);
        echo $data;
        exit;
    }else{
        $data = json_encode(['status' => false, 'message' => 'خطأ']);
        echo $data;
        exit;
    }
}