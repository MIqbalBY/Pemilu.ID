<!-- 
  Project     : Pemilu.ID Ambil Foto KTP
  Description : View kamera untuk ambil foto langsung dari device
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
  Date        : 9/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Foto KTP | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex flex-column align-items-center justify-content-center vh-100 text-center">

    <div class="login-card p-4 rounded-4 shadow-lg text-center">
        <h5 class="fw-bold mb-3">Ambil Foto KTP</h5>
        <video id="video" autoplay playsinline
            style="width: 100%; border-radius: 10px; border: 2px solid #000;"></video>

        <canvas id="canvas" style="display:none;"></canvas>

        <div class="mt-3 d-flex justify-content-center gap-3">
            <button id="captureBtn" class="btn btn-lanjut rounded-pill px-4 py-2">Ambil</button>
            <a href="{{ url('/register') }}" class="btn btn-register rounded-pill px-4 py-2">Kembali</a>
        </div>
    </div>

    <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');

    // aktifkan kamera
    navigator.mediaDevices.getUserMedia({
            video: true
        })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            alert('Kamera tidak dapat diakses: ' + err.message);
        });

    // ambil foto
    captureBtn.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        const dataUrl = canvas.toDataURL('image/png');
        localStorage.setItem('fotoKTP', dataUrl);
        alert('Foto berhasil diambil!');
    });
    </script>

</body>

</html>