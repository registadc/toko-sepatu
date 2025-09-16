<?php
require "konek.php";


$id_sepatu = $_GET['id_sepatu'];

$result = mysqli_query($conn, "SELECT * FROM sepatu WHERE id_sepatu='$id_sepatu'");
$row = mysqli_fetch_assoc($result);

// Jika tombol simpan ditekan
if (isset($_POST['submit'])) {
    if (ubah($_POST) > 0) {
        echo "<script>alert('Data berhasil diubah!'); window.location='sepatu.php';</script>";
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
        <h1>Edit Data</h1>
        <form action="" method="POST">
            <input type="hidden" name="id_sepatu" value="<?= $row['id_sepatu'] ?>">
            
            <label for="">Merk</label>
            <input type="text" name="merk" value="<?= $row['merk'] ?>"><br>

            <label for="">Harga</label>
            <input type="number" name="harga" value="<?= $row['harga'] ?>"><br>

            <label for="">Stok</label>
            <input type="number" name="stok" value="<?= $row['stok'] ?>"><br>

            <input type="submit" name="submit" value="Simpan">
        </form>
    </div>
    
</body>
</html>