<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Belum Tersedia</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error-container {
            text-align: center;
            padding: 40px 20px;
        }
        .error-emoji {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        .error-message {
            font-size: 24px;
            color: #e74c3c; /* Danger color from variables */
            margin-bottom: 30px;
            font-weight: bold;
        }
        .back-btn {
            display: inline-block;
            text-decoration: none;
            color: white;
            background-color: #4a90e2; /* Primary color */
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: background-color 0.3s, transform 0.2s;
        }
        .back-btn:hover {
            background-color: #357abd;
            transform: translateY(-2px);
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-20px);}
            60% {transform: translateY(-10px);}
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-container">
        <div class="error-emoji">😅</div>
        <div class="error-message">aduhh, fiturnya belum ditambahh</div>
        <p style="color: #666; margin-bottom: 30px;">
            Maaf ya, halaman yang kamu cari sedang dalam proses pengembangan.
        </p>
        <a href="index.php" class="back-btn">Kembali ke Index?</a>
    </div>
</div>

</body>
</html>
