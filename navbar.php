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
        padding-top: 70px;
      }

        .header-2 {
    width: 100%;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 12px 24px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 999;
    }

    .header-2 .flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1000px;
        margin: auto;
    }

    .navbar {
        display: flex;
        gap: 18px;
    }

    .navbar a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .navbar a:hover {
        background-color: #fce4ec;
        color: #7e18c2ff;
    }

    .judul {
        font-size: 18px;
        font-weight: 600;
        color: #c2185b;
        pointer-events: none;
        cursor: default;
        text-decoration: none;
    }
    </style>
</head>
<body>

     <div class="header-2">
        <div class="flex">

        <a href="tampil.php" class="judul">Toko Sepatu</a>

            <nav class="navbar">
                <a href="tampil.php">Home</a>
                <a href="search.php">Search</a>
                <a href="pembeli.php">Pembeli</a>
                <a href="sepatu.php">Sepatu </a>
            </nav>
        </div>
    </div>
</body>
</html>