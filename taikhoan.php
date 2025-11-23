<?php
$email = $_POST['email'];
$Password = $_POST['Password'];
if($email == "admin@gmail.com" && $Password == '123456'){
     echo "dang nhap thanh cong";
}else{
   echo "dang nhap khong thanh cong'";
}
?>