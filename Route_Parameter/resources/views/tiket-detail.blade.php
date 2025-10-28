<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket Wisata</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
            margin: 0;
            padding: 0;
            color: #002b5c;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 400px;
            padding: 30px;
            text-align: center;
        }

        h1 {
            color: #004c99;
            margin-bottom: 15px;
        }

        p {
            font-size: 18px;
            margin: 8px 0;
        }

        .btn {
            background: linear-gradient(135deg, #00bfff, #00e6e6);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: linear-gradient(135deg, #0099ff, #00c6ff);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ ucfirst(str_replace('-', ' ', $tempat)) }}</h1>
        <p>Harga Tiket: <strong>Rp {{ number_format($harga, 0, ',', '.') }}</strong></p>
        <p>Selamat menikmati wisata pantai yang indah 🌊</p>
        <a href="/tiket" class="btn">Kembali ke Daftar</a>
    </div>
</body>
</html>
