
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Aplikasi - SIRAYA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: #f4f8f5;
            color: #263b2d;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .container {
            width: 100%;
            max-width: 850px;
            background: white;
            border-radius: 24px;
            padding: 55px 35px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(30, 70, 40, 0.08);
        }

        .logo {
            width: 85px;
            height: 85px;
            margin: 0 auto 20px;
            background: #e5f4e8;
            color: #258044;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            color: #258044;
            letter-spacing: 2px;
        }

        .subtitle {
            margin-top: 8px;
            color: #84918a;
            font-size: 13px;
        }

        h1 {
            margin-top: 38px;
            font-size: 27px;
            line-height: 1.4;
        }

        .description {
            max-width: 550px;
            margin: 15px auto 0;
            color: #77847b;
            font-size: 14px;
            line-height: 1.8;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 30px;
            padding: 10px 18px;
            border-radius: 30px;
            background: #fff4df;
            color: #a36a0c;
            font-size: 12px;
            font-weight: 600;
        }

        .download-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
            padding: 14px 28px;
            background: #258044;
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .download-button:hover {
            background: #1c6836;
            transform: translateY(-2px);
        }

        .download-button.disabled {
            background: #aab7ad;
            cursor: not-allowed;
            pointer-events: none;
        }

        .back-link {
            display: block;
            margin-top: 30px;
            color: #75847a;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: #258044;
        }

        .footer {
            margin-top: 40px;
            color: #a0aaa3;
            font-size: 11px;
        }

        @media (max-width: 576px) {
            .container {
                padding: 40px 22px;
            }

            h1 {
                font-size: 22px;
            }

            .brand {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <div class="logo">
            <i class="fa-solid fa-recycle"></i>
        </div>

        <div class="brand">SIRAYA</div>

        <p class="subtitle">
            Sistem Informasi Bank Sampah Griya Ayu
        </p>

        <h1>Kelola Bank Sampah Lebih Mudah!</h1>

        <p class="description">
            Gunakan aplikasi mobile SIRAYA untuk mengakses layanan
            bank sampah dengan lebih praktis melalui smartphone.
        </p>

        <div class="status">
            <i class="fa-solid fa-clock"></i>
            Aplikasi sedang dalam tahap pengembangan
        </div>

        <br>

        <a href="#" class="download-button disabled">
            <i class="fa-brands fa-android"></i>
            Download Aplikasi
        </a>

        <a href="javascript:history.back()" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke halaman sebelumnya
        </a>

        <div class="footer">
            © {{ date('Y') }} SIRAYA - Bank Sampah Griya Ayu
        </div>

    </main>

</body>
</html>
