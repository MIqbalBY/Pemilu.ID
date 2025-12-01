<!--
  Project     : Pemilu.ID 
  Description : Forgot Password Page
  Created by  : Alexander Satryo Pinandhito Yudho Pratomo
  NRP         : 5026221135
  Date        : 25/11/2025 (New Update)
-->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password | Pemilu.ID</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">
  <style>
    /* Tombol Abu-abu (Default) */
    .btn-lanjut-grey {
      background-color: #D3D3D3; border: none; font-weight: 500; color: #6c757d;
    }
    .btn-lanjut-grey:disabled {
      background-color: #D3D3D3; color: #6c757d; opacity: 1;
    }
    /* Tombol Kuning (Aktif) */
    .btn-lanjut-yellow {
      background-color: #F7D44F; border: none; font-weight: 500; color: #000;
    }
    /* Input Abu-abu */
    .form-input-grey {
      background:#e9e9e9; border:none; height:45px;
    }
  </style>
</head>

<body class="d-flex align-items-center justify-content-center vh-100" 
      style="background-color:#0046AD; background-image:url('{{ asset('img/texture.png') }}'); background-size:cover; background-repeat:no-repeat;">

  <section class="container d-flex justify-content-center">
    
    <div class="modal-content border-0 rounded-4 p-4 text-center shadow-lg"
         style="background-color:#fff; max-width:330px; width: 100%;">
      
      <h6 class="fw-bold mb-3">Sistem akan mengirim OTP <br>ke email anda</h6>

      {{-- Pesan Error dari Controller (jika email tidak ditemukan) --}}
      @if (session('error'))
        <div class="alert alert-danger py-2 small">
            {{ session('error') }}
        </div>
      @endif
      
      <form action="{{ route('password.send.otp') }}" method="POST">
          @csrf
          <div class="mb-3">
              <input type="email" class="form-control rounded-pill form-input-grey px-3 text-center" 
                     id="emailInput" name="email" required placeholder="Masukan Email Anda...">
          </div>

          <button type="submit" id="btnLanjutEmail" 
                  class="btn btn-lanjut-grey text-dark rounded-pill px-4 py-2 mx-auto w-100" 
                  disabled>
              Lanjut
          </button>
      </form>
    </div>
    
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Logic Sederhana: Ubah warna tombol jika input terisi
    const emailInput = document.getElementById('emailInput');
    const btnLanjutEmail = document.getElementById('btnLanjutEmail');

    emailInput.addEventListener('input', function() {
        if (this.value.length > 0 && this.value.includes('@')) {
            btnLanjutEmail.disabled = false;
            btnLanjutEmail.classList.remove('btn-lanjut-grey');
            btnLanjutEmail.classList.add('btn-lanjut-yellow');
        } else {
            btnLanjutEmail.disabled = true;
            btnLanjutEmail.classList.remove('btn-lanjut-yellow');
            btnLanjutEmail.classList.add('btn-lanjut-grey');
        }
    });
  </script>
</body>
</html>