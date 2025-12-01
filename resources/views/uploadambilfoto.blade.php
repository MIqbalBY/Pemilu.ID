<!--
  Project     : Pemilu.ID User Profile Page
  Description : Profil pengguna dengan layout dua layer (biru + putih)
  Created by  : Kayla Putri Maharani (5026231158)
-->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload KTP | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="login-card p-4 rounded-4 shadow-lg text-start">
        <h5 class="fw-bold text-center mb-3">Upload/Ambil Foto KTP</h5>

        <ul class="small mb-3">
            <li>Pastikan posisi KTP di tengah frame dan terlihat jelas.</li>
            <li>Pastikan KTP masih berlaku.</li>
            <li>Gunakan foto dari KTP asli, bukan scan.</li>
        </ul>

        <!-- FORM UPLOAD -->
        <form action="{{ route('uploadKTP.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="text-center my-3">
                <label for="ktpFile" class="d-block border border-success rounded-4 p-4"
                    style="cursor:pointer; border-width:2px; border-style:solid; border-color:#5cb85c;">
                    <i class="bi bi-image fs-3 text-secondary d-block mb-1"></i>
                    <span class="text-secondary">Upload file</span>
                </label>

                <input type="file" id="ktpFile" name="ktpFile" class="d-none">
            </div>

            <!-- TOMBOL SIMPAN (hidden dulu) -->
            <button type="submit"
                    id="submitBtn"
                    class="btn btn-lanjut w-100 rounded-pill mt-2"
                    style="display:none;">
                Simpan
            </button>
        </form>

        <!-- Divider -->
        <div class="d-flex align-items-center justify-content-center my-3">
            <hr class="flex-grow-1">
            <span class="mx-2 small text-secondary">atau</span>
            <hr class="flex-grow-1">
        </div>

        <!-- Button ambil foto -->
        <div class="text-center">
            <a href="{{ url('/camera') }}" class="btn rounded-pill px-4 py-2 text-decoration-none"
                style="background-color:#BFEAC4; color:#000; font-weight:500;">
                <i class="bi bi-camera-fill me-2"></i> Ambil foto
            </a>
        </div>

    </div>

    <script>
        const ktpInput = document.getElementById('ktpFile');
        const submitBtn = document.getElementById('submitBtn');

        // Munculkan tombol submit HANYA jika user memilih file
        ktpInput.addEventListener('change', function() {
            if (ktpInput.files.length > 0) {
                submitBtn.style.display = "block";   // tampilkan tombol
            } else {
                submitBtn.style.display = "none";    // sembunyikan lagi jika kosong
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
