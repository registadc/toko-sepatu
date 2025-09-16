<?php
session_start();
include "konek.php"; 

if (!isset($_SESSION['email'])){
    header ("location:login.php?pesan=logindulu");
    exit;
}

$keyword = "";
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $query_sepatu = mysqli_query($conn, "SELECT * FROM sepatu WHERE merk LIKE '%$keyword%' OR harga LIKE '%$keyword%' OR stok LIKE '%$keyword%'");
} else {
    $query_sepatu = mysqli_query($conn, "SELECT * FROM sepatu");
}


$query_join = mysqli_query($conn, "
    SELECT 
        s.id_sepatu,
        s.merk,
        s.harga,
        s.stok,
        pd.qty,
        pd.subtotal,
        p.id_jual,
        p.tanggal,
        k.nama,
        p.total
    FROM sepatu s
    JOIN penjualan_detail pd ON s.id_sepatu = pd.id_sepatu
    JOIN penjualan p ON pd.id_jual = p.id_jual join konsumen k on k.id_konsumen = p.id_konsumen
")or die("Query Error: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sepatu & Penjualan</title>
    <style>
      body{
        margin: 0;
        padding: 0;
        /* background: url(bg1.jpeg); */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        /* padding-top: 50px;
        background-size: cover;       
        background-position: center;  
        background-repeat: no-repeat; 
        min-height: 100vh; 
        background-size: auto;  
        background-attachment: fixed;  */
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
        border: 1px solid #ddd;
        text-align: left;
    }
    
    table th{
        background-color: #c234a1ff;
        color: white;
        text-transform: uppercase;
    }
    
    </style>
</head>
<body>
    <?php include"navbar.php" ?>

<!-- <h2>Data Sepatu</h2> -->
<!-- Search Bar -->
<!-- <form method="GET" action="">
    <input type="text" name="keyword" placeholder="Cari merk/harga/stok" value="<?= htmlspecialchars($keyword); ?>">
    <input type="submit" value="Cari">
</form><br> -->




<div class="table">
    <h2>Data Penjualan</h2>
    <table border="1">
    <tr>
        <th>ID Jual</th>
        <th>Merk</th>
        <th>Nama Pembeli</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($query_join)) { ?>
    <tr>
        <td><?= $row['id_jual'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['total'] ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
            <a href="detail.php?id=<?= $row['id_sepatu']; ?>">Detail</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>


</body>
</html>
