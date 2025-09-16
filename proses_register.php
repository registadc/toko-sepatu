<?php
session_start();
include "konek.php";

//$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO user(username, email, password) VALUES ('$username', '$email', md5('$password'))";
$query = mysqli_query($conn,$sql);

if ($query) {
    header ("location:login.php?silahkanlogin");
    exit;
} else {
    header ("location:register.php?gagal");
    exit;
}

?>