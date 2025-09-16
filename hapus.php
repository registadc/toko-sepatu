<?php
require_once "konek.php";

$id_sepatu = $_GET['id_sepatu']; 
hapus($id_sepatu);

header("Location: sepatu.php");
exit;
?>