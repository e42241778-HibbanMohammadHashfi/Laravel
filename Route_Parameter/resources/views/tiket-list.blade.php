<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket Wisata</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
            margin: 0;
            padding: 0;
            color: #002b5c;
            min-height: 100vh;
        }

        .header-label {
            position: fixed;
            top: 20px;
            right: 30px;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.25);
        }
        .header-label::before {
            content: "🎟️ ";
        }

        .container {
            max-width: 1200px;
            margin: 100px auto 50px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .card {
            background: linear-gradient(to bottom right, #ffffff 20%, #e8f6ff 100%);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            padding: 25px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        }

        .card h2 {
            font-size: 22px;
            color: #004c99;
            margin-bottom: 10px;
        }

        .harga {
            font-size: 18px;
            color: #007bff;
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Tombol sebagai <a> agar pasti bisa diklik */
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #00bfff, #00e6e6);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(135deg, #0099ff, #00c6ff);
            transform: scale(1.05);
        }

        .footer {
            text-align: center;
            color: #ffffff;
            font-size: 14px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header-label">Tiket Wisata</div>

    <div class="container">
        @foreach($tiketList as $tiket)
        <div class="card">
            <h2>{{ $tiket['nama'] }}</h2>
            <div class="harga">Rp {{ number_format($tiket['harga'], 0, ',', '.') }}</div>

            <!-- Gunakan <a> agar pasti bisa ditekan -->
            <a href="/tiket/{{ str_replace(' ', '-', strtolower($tiket['nama'])) }}/{{ $tiket['harga'] }}" class="btn">
                Pesan Sekarang
            </a>
        </div>
        @endforeach
    </div>

    <div class="footer">© 2025 Jelajah Wisata Indonesia</div>
</body>
</html>
