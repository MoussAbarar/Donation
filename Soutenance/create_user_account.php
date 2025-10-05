<?php

include('./connect.php');

if(isset($_POST['name']) && isset($_POST['phone']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirmPassword']) && isset($_POST['wilaya']) && isset($_POST['commune'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $wilaya = $_POST['wilaya'];
    $commune = $_POST['commune'];

    if($name != "" && $phone != "" && $email != "" && $pass != "" && $confirmPassword != "" && $wilaya != "" && $commune != ""){
        if(preg_match('/^0\d{9}$/', $phone) && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) > 8 && preg_match('/^(?=.*[a-zA-Z])(?=.*\d).+$/', $pass) && $confirmPassword === $pass){
            $password = password_hash($pass, PASSWORD_DEFAULT);

            $select = $con->prepare("SELECT * FROM users where phone = ? OR email = ?");
            $select->bind_param("ss",$phone, $email);
            $select->execute();
            $result = $select->get_result();
            if($result->num_rows === 0){

            $stmt = $con->prepare("INSERT INTO users(username, phone, wilaya_user, commune_user, email, password) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssssss",$name, $phone, $wilaya, $commune, $email, $password);
            $stmt->execute();
            if($stmt){
                $data = json_encode(['status' => true, 'message' => 'تهانيا تم انشاء الحساب بنجاح']);
                echo $data;
                exit;
            }
            $stmt->close();
            }else{
                $data = json_encode(['status' => false, 'message' => 'رقم الهاتف أو الايمايل محجوز']);
                echo $data;
                exit;
            }
        }else{
            $data = json_encode(['status' => false, 'message' => 'يرجى التحقق من صحة المدخلات']);
            echo $data;
            exit;
        }
    }else{
        $data = json_encode(['status' => false, 'message' => 'يرجى ادخال كامل الحقول']);
        echo $data;
        exit;
    }
}

?>