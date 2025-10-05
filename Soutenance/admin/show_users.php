<?php

include('../connect.php');

if(isset($_POST['showUsers'])){
    $select = $con->prepare('SELECT * FROM users');
    $execute = $select->execute();
    $res = $select->get_result();
    while($row = $res->fetch_assoc()){
        $user_id = $row['user_id'];
        $username = $row['username'];
        $phone = $row['phone'];
        $wilaya = $row['wilaya_user'];
        $commune = $row['commune_user'];
        $email = $row['email'];
        $created_at = $row['created_at'];

        echo "<div class='user-card'>
        <h5>اسم المستخدم : $username</h5>
        <p>البريد الالكتروني : $email</p>
        <p>الهاتف : $phone</p>
        <p>العنوان : $commune ($wilaya)</p>
        <p>وقت انشاء الحساب : $created_at</p>
        <button class='btn-ban'>حظر</button>
      </div>";
    }

}

?>