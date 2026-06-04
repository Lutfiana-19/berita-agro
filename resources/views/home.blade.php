<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:0;
            background:#f4f4f4;
        }

        .navbar{
            background:#1e293b;
            color:white;
            padding:20px;
            font-size:24px;
            font-weight:bold;
        }

        .container{
            width:90%;
            margin:auto;
            margin-top:30px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:20px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .card h2{
            margin-top:0;
        }

        .kategori{
            color:blue;
            font-size:14px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        Portal Berita
    </div>

    <div class="container">

        <div class="card">
            <p class="kategori">Teknologi</p>
            <h2>Laravel Berhasil Diinstall</h2>
            <p>
                Portal berita Laravel berhasil dibuat menggunakan VS Code dan Laragon.
            </p>
        </div>

        <div class="card">
            <p class="kategori">Pendidikan</p>
            <h2>Belajar Laravel Untuk Pemula</h2>
            <p>
                Laravel mempermudah pembuatan website dinamis dengan PHP.
            </p>
        </div>

    </div>

</body>
</html>