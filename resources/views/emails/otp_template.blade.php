<!--
  Project     : Pemilu.ID 
  Description : OTP Email Template
  Created by  : Alexander Satryo Pinandhito Yudho Pratomo
  NRP         : 5026221135
  Date        : 25/11/2025 (New Update)
-->

<!DOCTYPE html>
<html>
<head>
    <title>Kode OTP</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; color: #333;">
    
    <h3>Halo, Pengguna Pemilu.ID!</h3>
    
    <p>Kami menerima permintaan untuk mereset password akun Anda.</p>
    <p>Silakan masukkan kode OTP berikut ke dalam aplikasi:</p>
    
    <div style="background-color: #f4f4f4; padding: 15px; text-align: center; border-radius: 10px; margin: 20px 0;">
        <h1 style="letter-spacing: 5px; color: #0046AD; margin: 0;">
            {{ $otp }}
        </h1>
    </div>

    <p>Kode ini bersifat rahasia. Jangan berikan kepada siapapun.</p>
    <br>
    <p style="font-size: 12px; color: #888;">
        Jika Anda tidak merasa meminta kode ini, abaikan saja email ini.
    </p>
</body>
</html>