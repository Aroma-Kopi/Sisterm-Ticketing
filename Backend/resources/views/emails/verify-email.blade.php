<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
            color: #333333;
            line-height: 1.6;
        }
        .content h2 {
            color: #2c3e50;
            margin-top: 0;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .verify-button {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .verify-button:hover {
            background-color: #2980b9;
        }
        .footer {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666666;
            border-top: 1px solid #dddddd;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 12px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ticketing System</h1>
        </div>

        <div class="content">
            <h2>Halo {{ $user->name }},</h2>

            <p>Terima kasih telah mendaftar di Ticketing System. Untuk menyelesaikan proses registrasi, silahkan verifikasi email Anda dengan mengklik tombol di bawah ini:</p>

            <div class="button-container">
                <a href="{{ $verificationUrl }}" class="verify-button">Verifikasi Email Saya</a>
            </div>

            <p>Atau copy dan paste link berikut ke browser Anda:</p>
            <p style="word-break: break-all; background-color: #f4f4f4; padding: 10px; border-radius: 4px;">
                {{ $verificationUrl }}
            </p>

            <div class="warning">
                <strong>Perhatian:</strong> Link verifikasi ini akan berlaku selama 60 menit. Jika link sudah expired, Anda dapat meminta link verifikasi baru saat login.
            </div>

            <p>Jika Anda tidak melakukan registrasi, silahkan abaikan email ini.</p>

            <p>Terbaik,<br>Tim Ticketing System</p>
        </div>
    </div>
</body>
</html>
