<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            color: #16a34a;
            text-align: center;
        }

        .data {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        a {
            display: block;
            text-align: center;
            background: #2563eb;
            color: white;
            padding: 12px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Mahasiswa Berhasil Disimpan!</h2>

    <div class="data">
        <p><strong>Nama:</strong> {{ session('nama') }}</p>
        <p><strong>NIM:</strong> {{ session('nim') }}</p>
    </div>

    <a href="/">Kembali ke Form</a>
</div>

</body>
</html>
