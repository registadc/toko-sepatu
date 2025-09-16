<?php
include "konek.php";

// fungsi tambah data
function tambah($data) {
    global $conn;
    $merk = htmlspecialchars($data["merk"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok  = htmlspecialchars($data["stok"]);

    $query = "INSERT INTO sepatu (merk, harga, stok) VALUES ('$merk','$harga','$stok')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// handle submit form
if (isset($_POST['kirim'])) {
    if (tambah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil ditambahkan');
            document.location.href = 'sepatu.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambahkan');
            document.location.href = 'sepatu.php';
        </script>
        ";
    }
}

// ambil data dari DB
$query_sepatu = mysqli_query($conn, "SELECT * FROM sepatu");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sepatu</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        background-color: #ffb4d2ff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding-top: 50px;
    }

    .container {
        display: flex;
        width: 95%;
        margin: 0 auto;
        gap: 20px;
        padding-top: 80px;
    }

    /* --- tabel --- */
    .table-box {
        flex: 2;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .table-box h2 {
        text-align: center;
        color: #c2185b;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    table th, table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
    }

    table th {
        background-color: #ff7bcdff;
        color: white;
        text-transform: uppercase;
    }

    table tr:nth-child(even) {
        background: #f9f9f9;
    }

    /* --- form --- */
    .form-container {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        height: fit-content;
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
        width: 100%;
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

    .form-container input[type="submit"] {
        width: 100%;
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
<?php include "navbar.php" ?>

<div class="container">
    <!-- tabel -->
    <div class="table-box">
        <h2>Data Sepatu</h2>
        <table>
            <tr>
                <th>ID Sepatu</th>
                <th>Merk</th>
                <th>Stok</th>
                <th>Harga</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($query_sepatu)) { ?>
            <tr>
                <td><?= $row['id_sepatu'] ?></td>
                <td><?= $row['merk'] ?></td>
                <td><?= $row['stok'] ?></td>
                <td><?= $row['harga'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <!-- form -->
    <div class="form-container">
        <h2>Form Tambah Data</h2>
        <form action="" method="post">
            <label for="merk">Merk</label>
            <input type="text" name="merk" id="merk" required>

            <label for="harga">Harga</label>
            <input type="text" name="harga" id="harga" required>

            <label for="stok">Stok</label>
            <input type="text" name="stok" id="stok" required>

            <input type="submit" name="kirim" value="Simpan Data">
        </form>
    </div>
</div>
</body>
</html>
