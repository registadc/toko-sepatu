<?php
include "konek.php"; 

$keyword = "";
if (isset($_GET['keyword']) && $_GET['keyword'] != "") {
    $keyword = $_GET['keyword'];
    $query = "
        SELECT * FROM sepatu
        WHERE merk LIKE '%$keyword%'
        OR harga LIKE '%$keyword%'
        OR stok LIKE '%$keyword%'
    ";
} else {
    $query = "SELECT * FROM sepatu";
}

$query_sepatu = mysqli_query($conn, $query) or die("Query Error: " . mysqli_error($conn));

?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Sepatu</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #cbdefaff;
    }

    /* Container utama */
    .container {
        max-width: 900px;
        margin: 30px auto;
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    /* Search bar */
    form {
        max-width: 600px;
        margin: 20px auto;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    form input[type="text"] {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }

    form input[type="text"]:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 6px rgba(79, 70, 229, 0.3);
    }

    form input[type="submit"] {
        padding: 10px 20px;
        background: #ed67d0ff;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    form input[type="submit"]:hover {
        background: #3730a3;
        transform: scale(1.05);
    }

    /* Card style */
    .card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        text-align: center;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0,0,0,0.12);
    }

    .card h3 {
        margin: 0 0 10px;
        color: #1f2937;
        font-size: 18px;
    }

    .card p {
        margin: 5px 0;
        font-size: 14px;
        color: #374151;
    }

    /* Pesan tidak ada data */
    .container p {
        grid-column: 1 / -1;
        text-align: center;
        font-size: 16px;
        color: #6b7280;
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
    
    <form method="GET" action="">
    <input type="text" name="keyword" placeholder="Cari merk/harga/stok" value="<?= htmlspecialchars($keyword); ?>">
    <input type="submit" value="Cari">
</form>

<div class="card-wrapper">
    <div class="kartu">
        <?php 
        if (mysqli_num_rows($query_sepatu) > 0) {
            while ($sepatu = mysqli_fetch_assoc($query_sepatu)) { ?>
                <div class="card">
                    <p><b>Merk : </b><?= $sepatu['merk']?></p>
                    <p><b>Stok : </b><?= $sepatu['stok']?></p>
                    <p><b>Harga : </b><?= $sepatu['harga']?></p>
                    <a href="hapus.php?id_sepatu=<?=$sepatu['id_sepatu'] ?>">Hapus</a>
                    <a href="edit.php?id_sepatu=<?=$sepatu['id_sepatu'] ?>">Edit</a>
                </div>
        <?php } 
        } else {
            echo "<p>Tidak ada data ditemukan</p>";
        }
        ?>     
    </div>
</div>


</body>
</html>