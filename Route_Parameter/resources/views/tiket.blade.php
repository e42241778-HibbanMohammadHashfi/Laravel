<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Tiket Wisata</title>
    <style>
        /* ===== Global ===== */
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
            overflow: hidden;
            position: relative;
        }

        /* ===== Wave Background ===== */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 160px;
            background: radial-gradient(circle at 50% 50%, #fdfd96 0%, #ffe07a 40%, #ffffff 100%);
            clip-path: ellipse(75% 40% at 50% 100%);
            opacity: 0.9;
        }

        /* ===== Header Label ===== */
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

        /* ===== Card ===== */
        .card {
            background: linear-gradient(to bottom right, #ffffff 20%, #e8f6ff 100%);
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            max-width: 500px;
            width: 90%;
            padding: 45px 35px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }

        /* ===== Title ===== */
        .card h1 {
            font-size: 30px;
            color: #004c99;
            margin-bottom: 25px;
            position: relative;
        }

        .card h1::after {
            content: "";
            width: 90px;
            height: 4px;
            background: linear-gradient(to right, #00bfff, #00e5ff);
            display: block;
            margin: 12px auto 0 auto;
            border-radius: 2px;
        }

        /* ===== Info Section ===== */
        .info {
            text-align: left;
            margin-top: 10px;
            font-size: 18px;
            line-height: 1.8;
        }

        .info span {
            color: #007bff;
            font-weight: 600;
        }

        /* ===== Button Style ===== */
        .btn {
            margin-top: 30px;
            background: linear-gradient(135deg, #00bfff, #0099ff);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(135deg, #0099ff, #00e6e6);
            transform: scale(1.05);
        }

        /* ===== Footer ===== */
        .footer {
            margin-top: 35px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header-label">Tiket Wisata</div>

    <div class="card">
        <h1>Informasi Tiket Wisata</h1>
        <div class="info">
            <p>Tempat Wisata: <span>{{ ucfirst(str_replace('-', ' ', $tempat)) }}</span></p>
            <p>Harga Tiket: <span>Rp {{ number_format($harga, 0, ',', '.') }}</span></p>
        </div>

        <button class="btn">Pesan Sekarang</button>

        <div class="footer">© 2025 Jelajah Wisata Indonesia</div>
    </div>

    <div class="wave"></div>
</body>
</html>
