<?php
include "konek.php";

$query_sepatu = mysqli_query($conn, "SELECT * FROM konsumen");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
         body{
        margin: 0;
        padding: 0;
        background-color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding-top: 50px;
      }

    table{
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        text-align: center;
    }

    .table h2 {
        text-align: center;   
        margin: 20px 0;       
        color: #c2185b;
        font-size: 24px;
    }

    table th, table td{
        padding: 12px 15px;
        border: 1px solid #ddddddff;
        text-align: left;
        background-color: #f8e5edff;
    }
    
    table th{
        background-color: #ffffffff;
        color: white;
        text-transform: uppercase;
        color: #c2185b;
    }
    </style>
</head>
<body>
    <?php include"navbar.php" ?>

<div class="table">
     <h2>Data Pembeli</h2>
    <table border="1">
        <tr>
            <th>ID Pembeli</th>
            <th>Nama</th>
            <th>Alamat</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($query_sepatu)) { ?>
        <tr>
            <td><?= $row['id_konsumen'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['alamat'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
    
</body>
</html>