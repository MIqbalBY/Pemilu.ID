<!--
  Project     : Pemilu.ID 
  Description : Reset Password Page
  Created by  : Alexander Satryo Pinandhito Yudho Pratomo
  NRP         : 5026221135
  Date        : 25/11/2025 (New Update)
-->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | Pemilu.ID</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">
  <style>
    /* ============================================== */
    /* TAMBAHAN CSS: Style untuk tombol dan input */
    /* ============================================== */

    /* Style untuk tombol ABU-ABU SOLID (saat disabled) */
    .btn-lanjut-grey:disabled {
      background-color: #D3D3D3;
      border: none;
      font-weight: 500;
      color: #6c757d;
      opacity: 1; /* Mencegah transparansi */
    }
    /* Style untuk tombol KUNING (saat aktif) */
    .btn-lanjut-yellow {
      background-color: #F7D44F; /* Warna Kuning dari desain */
      border: none;
      font-weight: 500;
      color: #000; /* Teks hitam */
    }
    
    /* Style untuk input abu-abu (sesuai desain Anda) */
    .form-input-grey {
      background:#e9e9e9; 
      border:none; 
      height:45px;
    }
    
    /* ============================================== */
    /* PERUBAHAN: Baris .form-input-grey:focus di bawah ini DIHAPUS 
    /* .form-input-grey:focus {
    /* background: #fff; border-color: #0046AD; box-shadow: none;
    /* }
    /* ============================================== */

    /* Style untuk kartu login (sama seperti di signin.blade.php) */
    .login-card {
        background-color: #fff;
        max-width: 400px; 
        margin: 0 auto;
        width: 90%;
    }
  </style>
</head>
<body class="home-body d-flex align-items-center justify-content-center vh-100">

  <div class="login-card p-4 rounded-4 shadow-lg text-start">
      <h5 class="fw-bold mb-3">Masukan Password Baru</h5>

      <form action="{{ route('password.reset.post') }}" method="POST">
          @csrf
          <div class="mb-3">
              <input type="password" name="password" id="password" 
                     class="form-control rounded-pill form-input-grey px-3" 
                     placeholder="Password">
          </div>
          <div class="mb-3">
              <input type="password" name="password_confirmation" id="password_confirmation" 
                     class="form-control rounded-pill form-input-grey px-3" 
                     placeholder="Tulis Ulang Password">
          </div>

          <button type="submit" id="resetLanjutButton" 
                  class="btn btn-lanjut-grey text-dark rounded-pill w-100 py-2 text-center" 
                  disabled>
              Lanjut
          </button>
      </form>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const lanjutButton = document.getElementById('resetLanjutButton');

    // Buat fungsi untuk mengecek input
    function checkInputs() {
        const passValue = passwordInput.value;
        const confirmValue = passwordConfirmInput.value;

        // Cek jika KEDUA input sudah diisi
        if (passValue.length > 0 && confirmValue.length > 0) {
            lanjutButton.disabled = false; // Aktifkan tombol
            lanjutButton.classList.remove('btn-lanjut-grey');
            lanjutButton.classList.add('btn-lanjut-yellow');
        } else {
            lanjutButton.disabled = true; // Nonaktifkan tombol
            lanjutButton.classList.add('btn-lanjut-grey');
            lanjutButton.classList.remove('btn-lanjut-yellow');
        }
    }

    // Panggil fungsi cek setiap kali ada ketikan
    passwordInput.addEventListener('input', checkInputs);
    passwordConfirmInput.addEventListener('input', checkInputs);
  </script>
</body>
</html>