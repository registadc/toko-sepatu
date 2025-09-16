<?php
require "konek.php";


include "konek.php";

$id_jual = $_GET['id_jual']; // id_jual dikirim lewat URL

$query = "
   SELECT 
    p.id_jual,
    k.id_konsumen,
    k.nama,
    s.id_sepatu,
    s.merk,
    s.harga,
    s.stok
FROM penjualan p
JOIN konsumen k 
    ON p.id_konsumen = k.id_konsumen
JOIN penjualan_detail pd 
    ON p.id_jual = pd.id_jual          
JOIN sepatu s 
    ON pd.id_sepatu = s.id_sepatu     
WHERE p.id_jual = '$id_jual';

";
$data = mysqli_fetch_assoc(mysqli_query($conn, $query));

// untuk dropdown
$konsumen = mysqli_query($conn, "SELECT * FROM konsumen");
$sepatu = mysqli_query($conn, "SELECT * FROM sepatu");

// update data
if (isset($_POST['simpan'])) {
    $id_jual = $_POST['id_jual'];
    $id_konsumen = $_POST['id_konsumen'];
    $id_sepatu = $_POST['id_sepatu'];

    // ambil harga & stok terbaru dari sepatu
    $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga, stok FROM sepatu WHERE id_sepatu='$id_sepatu'"));
    $harga = $s['harga'];
    $stok = $s['stok'];

    // update penjualan
    mysqli_query($conn, "UPDATE penjualan 
                         SET id_konsumen='$id_konsumen', id_sepatu='$id_sepatu' 
                         WHERE id_jual='$id_jual'");

    echo "<script>alert('Data berhasil diubah!');window.location='detail.php?id=$id_jual';</script>";
}

if (isset($_POST['submit'])) {
    if (ubah($_POST) > 0) {
        echo "<script>alert('Data berhasil diubah!'); window.location='tampil.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        background-color: #ffb4d2ff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding-top: 50px;
    }

    .form-container {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        height: 100%;
        margin: 0 auto;
        width: 700px;
        justify-content: center;
        align-items: center;
        
    }

    .form-container h2 {
        text-align: center;
        color: #c2185b;
        margin-bottom: 20px;
    }

    .form-container label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #333;
    }

    .form-container input[type="text"] {
        width: 650px;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-container input[type="text"]:focus {
        border-color: #c2185b;
        box-shadow: 0 0 6px rgba(194,24,91,0.3);
        outline: none;
    }

     .form-container input[type="number"] {
        width: 650px;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-container input[type="number"]:focus {
        border-color: #c2185b;
        box-shadow: 0 0 6px rgba(194,24,91,0.3);
        outline: none;
    }

    .form-container input[type="submit"] {
        width: 650px;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background-color: #c2185b;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .form-container input[type="submit"]:hover {
        background-color: #a0144a;
        transform: scale(1.02);
    }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Data</h2>
       <form method="POST">
    <input type="hidden" name="id_sepatu" value="<?= $data['id_sepatu'] ?>">

    <label>Pembeli</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" placeholder="Masukkan nama pembeli">

    <label>Merk Sepatu</label>
    <input type="text" name="merk" value="<?= htmlspecialchars($data['merk']) ?>" placeholder="Masukkan merk sepatu">

    <label>Harga</label>
    <input type="number" name="harga" value="<?= htmlspecialchars($data['harga']) ?>" placeholder="Masukkan Harga">

    <label>Stok</label>
    <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']) ?>" placeholder="Masukkan Stok">

    <!-- <p><b>Harga :</b> Rp <?= number_format($data['harga']) ?></p>
    <p><b>Stok :</b> <?= $data['stok'] ?></p> -->

    <input type="submit" name="submit" value="Simpan Perubahan">
</form>

    </div>
    
</body>
</html>