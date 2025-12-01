<!--
  Project     : Pemilu.ID 
  Description : Verify OTP Page
  Created by  : Alexander Satryo Pinandhito Yudho Pratomo
  NRP         : 5026221135
  Date        : 25/11/2025 (New Update)
-->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi OTP | Pemilu.ID</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <style>

    .otp-box {
      width: 45px; 
      height: 45px; 
      border-radius: 10px; 
      background: #e9e9e9;
      border: 1px solid #e9e9e9;
    }
    .otp-box:focus {
      background: #fff;
      border-color: #0046AD;
      box-shadow: none;
    }
    
    /* Style tombol ABU-ABU (Default/Disabled) */
    .btn-lanjut-grey {
      background-color: #D3D3D3;
      border: none;
      font-weight: 500;
      color: #6c757d;
    }
    
    /* Style tombol KUNING (Active) - TAMBAHAN BARU */
    .btn-lanjut-yellow {
      background-color: #F7D44F;
      border: none;
      font-weight: 500;
      color: #000;
    }
  </style>
</head>
<body style="background-color:#0046AD; background-image:url('{{ asset('img/texture.png') }}'); background-size:cover; background-repeat:no-repeat;">

  <section class="container">
    
    <form id="otpForm" action="{{ route('password.verify') }}" method="POST">
      @csrf

      <div class="modal-content border-0 rounded-4 p-4 text-center"
           style="background-color:#fff; max-width:330px; margin: 8rem auto 0;">
        
        <h6 class="fw-bold mb-3">Sistem Mengirim Kode OTP ke<br>Email Masukan OTP</h6>

        @if (session('message'))
          <div class="alert alert-info py-2 small">{{ session('message') }}</div>
        @endif
        @if (session('error'))
          <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif
        @error('otp')
          <div class="alert alert-danger py-2 small">{{ $message }}</div>
        @endif

        <div class="d-flex justify-content-center gap-2 mb-4" id="otp-inputs">
          <input type="text" name="otp_1" maxlength="1" class="form-control text-center otp-box" inputmode="numeric">
          <input type="text" name="otp_2" maxlength="1" class="form-control text-center otp-box" inputmode="numeric">
          <input type="text" name="otp_3" maxlength="1" class="form-control text-center otp-box" inputmode="numeric">
          <input type="text" name="otp_4" maxlength="1" class="form-control text-center otp-box" inputmode="numeric">
        </div>

        <input type="hidden" name="otp" id="otp_full">

        <button type="submit" id="btnSubmit" 
                class="btn btn-lanjut-grey text-dark rounded-pill px-4 py-2 mx-auto" 
                style="width:160px;" disabled>
            Lanjut
        </button>
      </div>
    </form>
    
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    const otpInputsContainer = document.getElementById('otp-inputs');
    const otpForm = document.getElementById('otpForm');
    const hiddenOtpInput = document.getElementById('otp_full');
    const inputs = otpInputsContainer.querySelectorAll('input.otp-box');
    const btnSubmit = document.getElementById('btnSubmit');

    // Fungsi untuk cek apakah semua kotak terisi
    function checkOtpStatus() {
        let allFilled = true;
        inputs.forEach(input => {
            if (input.value === '') {
                allFilled = false;
            }
        });

        if (allFilled) {
            // Jika Penuh: Tombol jadi Kuning & Bisa diklik
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('btn-lanjut-grey');
            btnSubmit.classList.add('btn-lanjut-yellow');
        } else {
            // Jika Belum: Tombol jadi Abu & Disabled
            btnSubmit.disabled = true;
            btnSubmit.classList.remove('btn-lanjut-yellow');
            btnSubmit.classList.add('btn-lanjut-grey');
        }
    }

    otpInputsContainer.addEventListener('input', (e) => {
      const target = e.target; 
      const val = target.value;
      
      if (isNaN(val)) { target.value = ''; return; }
      
      if (val != '') {
        const next = target.nextElementSibling;
        if (next) { next.focus(); }
      }
      
      // Cek status tombol setiap kali mengetik
      checkOtpStatus();
    });

    otpInputsContainer.addEventListener('keyup', (e) => {
      const target = e.target;
      if (e.key === 'Backspace' || e.key === 'Delete') {
        const prev = target.previousElementSibling;
        if (prev) { prev.focus(); }
      }
      // Cek status tombol setiap kali hapus
      checkOtpStatus();
    });

    otpForm.addEventListener('submit', () => {
      let otpValue = '';
      inputs.forEach(input => { otpValue += input.value; });
      hiddenOtpInput.value = otpValue;
    });
  </script>
</body>
</html>