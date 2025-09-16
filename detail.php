<?php
include "konek.php";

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       .card-wrapper{
    margin: 40px auto;
    display: flex;
    justify-content: center; /* card ke tengah horizontal */
}

.kartu{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px,1fr));
    gap: 20px;
    justify-items: center; /* setiap card ditaruh di tengah */
}

.card{
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    text-align: center; /* tulisan di dalam card rata tengah */
    width: 300px; /* biar semua card ukurannya konsisten */
}

.card:hover{
    transform: translateY(-5px);
    box-shadow:  0 10px 15px rgba(0, 0, 0, 0.1);
}

.card p{
    padding: 10px 15px;
    border-bottom: 1px solid #f3f3f3;
}

.card p:last-of-type{
    border-bottom: none;
}

.card b {
    color: #1f2937;
}

.card a {
    display: inline-block;
    margin: 10px 5px;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    background: #ed67d0ff;
    color: white;
    transition: all 0.3s ease;
}

.card a:hover{
    opacity: 0.9;
    transform: scale(1.05);
}

h3 {
    font-size: 1.5rem;
    margin: 40px 0 20px;
    text-align: center; /* judul di tengah */
}

    </style>
</head>
<body>
    <?php include"navbar.php" ?>
    
    <h3>Detail</h3>

    <div class="card-wrapper">
        <div class="kartu">
        <?php while ($sepatu=mysqli_fetch_assoc($query_join)) { ?>
            <div class="card">
                <p><b>Id Jual : </b><?= $sepatu['id_jual'] ?></p>
                <p><b>Merk : </b><?= $sepatu['merk']?></p>
                <p><b>Nama : </b><?= $sepatu['nama']?></p>
                <p><b>Harga : </b><?= $sepatu['total']?></p>
                <p><b>Stok : </b><?= $sepatu['stok']?></p>
                <a href="hapus.php?id_sepatu=<?=$sepatu['id_sepatu'] ?>">Hapus</a>
                <a href="edit2.php?id_jual=<?=$sepatu['id_jual'] ?>">Edit</a>

            </div>
    <?php } ?>     
        </div>
    </div>
</body>
</html>