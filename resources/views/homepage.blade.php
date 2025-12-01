<!--
  Project     : Pemilu.ID Home Page
  Description : Mobile home screen after login (Carousel + Buttons)
  Created by  : Kayla Putri Maharani dan Muhammad Iqbal Baiduri Yamani (Password)
  NRP         : 5026231158 dan 5026221103
  Date        : 25/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Beranda | Pemilu.ID</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">

  <!-- App CSS -->
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<!-- Tambah class home-body agar pattern overlay aktif seperti events -->
<body class="home-body">

  <!-- ===== Navbar ===== -->
  <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-end align-items-center position-relative" style="z-index:10;">
    <div class="d-flex align-items-center gap-3">
      <a href="/inbox" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
      <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <!-- ===== Carousel ===== -->
  <section class="text-center" style="margin-top: 35px; margin-bottom: 10px;">
    <div id="carouselBanner" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('img/banner1.png') }}" class="d-block mx-auto rounded-4" alt="Banner 1"
            style="max-width: 90%; height: auto;">
        </div>
        <div class="carousel-item">
          <img src="{{ asset('img/banner2.png') }}" class="d-block mx-auto rounded-4" alt="Banner 2"
            style="max-width: 90%; height: auto;">
        </div>
        <div class="carousel-item">
          <img src="{{ asset('img/banner3.png') }}" class="d-block mx-auto rounded-4" alt="Banner 3"
            style="max-width: 90%; height: auto;">
        </div>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </section>

  <!-- ===== Layer Putih + Tombol ===== -->
  <section class="white-section">
    <!-- Ganti Lokasi TPS -->
    <div class="menu-card" style="background-color:#A3E99E; cursor: pointer;" onclick="window.location.href='/maps'">
      <i class="bi bi-geo-alt-fill fs-2 mb-2"></i>
      <h6 class="fw-medium mb-0">Ganti Lokasi TPS</h6>
    </div>

    <!-- Verifikasi Kode QR (buka modal password) -->
    <div class="menu-card" style="background-color:#DEC85A;" data-bs-toggle="modal" data-bs-target="#passwordModal">
      <i class="bi bi-check2 fs-2 mb-2"></i>
      <h6 class="fw-medium mb-0">Verifikasi Kode QR</h6>
    </div>
  </section>

  <!-- ======================
       MODAL: Password Untuk Lanjut
  ====================== -->
  <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4" style="background: white; border-radius: 30px; overflow: hidden;">
        <div class="modal-body text-center py-4" style="font-family: 'Outfit', sans-serif;">

          <!-- Input password -->
          <input
            type="password"
            id="qrPassword"
            class="form-control mx-auto mb-2"
            placeholder="Masukkan password"
            autocomplete="current-password"
            style="width:85%; height:59px; background:#C1C1C1; border-radius:29px; border:0; font-family:'Outfit',sans-serif; text-align:center; font-size:18px; color:#000;">

          <!-- Pesan error (opsional; default hidden) -->
          <div id="pwdError" class="text-danger small d-none mb-3">Password yang dimasukkan salah</div>

          <!-- Title -->
          <div class="fw-medium mb-3" style="font-size: 20px;">Password Untuk Lanjut</div>

          <!-- Tombol Lanjut (aktif saat input terisi) -->
          <button
            id="btnLanjut"
            type="button"
            class="btn w-50 py-2 btn-lanjut"
            disabled
            style="border-radius:25px; font-size:20px; font-weight:500; box-shadow:-5px 6px 17.5px rgba(0, 0, 0, 0.25);">
            Lanjut
          </button>

        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Script interaksi modal password (enable button saat ada input) -->
  <script>
    (function () {
      const input   = document.getElementById('qrPassword');
      const button  = document.getElementById('btnLanjut');
      const errorEl = document.getElementById('pwdError');

      if (!input || !button) return;

      // DEMO: tujuan setelah lanjut (bisa diarahkan ke /events atau scan page)
      const NEXT_URL = '/events';

      function syncButtonState() {
        const filled = input.value.trim().length > 0;
        button.disabled = !filled;
        button.classList.toggle('enabled', filled);
        if (!filled) {
          errorEl.classList.add('d-none');
          input.classList.remove('is-invalid');
        }
      }

      input.addEventListener('input', syncButtonState);
      input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !button.disabled) button.click();
      });

      button.addEventListener('click', async () => {
        errorEl.classList.add('d-none');
        input.classList.remove('is-invalid');
        button.disabled = true;

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
          const res = await fetch('/scan/password', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': token,
              'Accept': 'application/json'
            },
            body: JSON.stringify({ password: input.value })
          });

          if (res.ok) {
            const data = await res.json();
            const modalEl = document.getElementById('passwordModal');
            const modal   = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.hide();
            window.location.href = data.next || NEXT_URL;
            return;
          }
          if (res.status === 422) {
            // validation or wrong password
            errorEl.textContent = 'Password yang dimasukkan salah';
            errorEl.classList.remove('d-none');
            input.classList.add('is-invalid');
          } else if (res.status === 401 || res.status === 419) {
            // unauthenticated or CSRF expired
            errorEl.textContent = 'Sesi habis. Silakan login ulang.';
            errorEl.classList.remove('d-none');
            // optionally redirect to signin
            // window.location.href = '/signin';
          } else {
            errorEl.textContent = 'Terjadi kesalahan. Coba lagi.';
            errorEl.classList.remove('d-none');
          }
        } catch (e) {
          console.error(e);
          errorEl.textContent = 'Terjadi kesalahan. Coba lagi.';
          errorEl.classList.remove('d-none');
        } finally {
          syncButtonState();
        }
      });

      document.getElementById('passwordModal').addEventListener('shown.bs.modal', () => {
        input.focus();
        syncButtonState();
      });

      syncButtonState();
    })();
  </script>

  <!-- CSS kecil spesifik modal (boleh dipindah ke style.css) -->
  <style>
    .btn-lanjut { background:#B3B3B3; color:#000; }
    .btn-lanjut.enabled { background:#F9D252 !important; color:#000 !important; }
    .is-invalid { outline:2px solid #dc3545; }
    .modal-backdrop.show { backdrop-filter: blur(4px); background-color: rgba(0,0,0,.25); }
  </style>

</body>
</html>