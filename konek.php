<?php
$conn = mysqli_connect("localhost","root","","tokosepatu_regista");

if (!function_exists('tambah')) {
    function tambah($data) {
        global $conn;
        $merk = htmlspecialchars($data['merk']);
        $stok = htmlspecialchars($data['stok']);
        $harga = htmlspecialchars($data['harga']);
        $query = "INSERT INTO sepatu (merk,stok,harga) VALUES ('$merk','$stok','$harga')";
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }
}


if (!function_exists('query')) {
    function query($query) {
        global $conn;
        $result = mysqli_query($conn, $query);
        $rows = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}

if (!function_exists('ubah')) {
    function ubah($data) {
        global $conn;

        $id    = $data['id_sepatu'] ?? null; // jika tetap butuh id_sepatu
        $merk  = htmlspecialchars($data['merk'] ?? $data['merk_sepatu'] ?? '');
        $stok  = htmlspecialchars($data['stok'] ?? '');
        $harga = htmlspecialchars($data['harga'] ?? '');

       
        if (!$id) {
            return 0; 
        }

        $query = "UPDATE sepatu 
                  SET merk = '$merk', stok = '$stok', harga = '$harga' 
                  WHERE id_sepatu = $id";
        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
}


if (!function_exists('hapus')) {
    function hapus($id_sepatu) {
        global $conn;
        $query = "DELETE FROM sepatu WHERE id_sepatu = $id_sepatu";
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }
}





?>