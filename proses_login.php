<?php
session_start();
include "konek.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE email = '$email' AND password = md5('$password')";
$query = mysqli_query($conn,$sql);

if(mysqli_num_rows($query) == 1){
    $_SESSION['email'] = $email;
    header ("location:tampil.php?login=sukses");
    exit;
}else{
    header ("location:login.php?login=gagal");
    exit;
}

?>