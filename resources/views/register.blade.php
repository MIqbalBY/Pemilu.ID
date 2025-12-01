<!--
  Project     : Pemilu.ID Register Page
  Description : Register + Pop-up OTP
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
  Date        : 9/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="login-card p-4 rounded-4 shadow-lg text-start">

        <h5 class="fw-bold mb-3 text-center">Daftar</h5>

        <form action="{{ route('register.process') }}" method="POST">
    @csrf


            <div class="mb-3">
                <input type="text" name="NIK" class="form-control form-input" placeholder="NIK">
            </div>

            <div class="mb-3">
                <input type="text" name="Nama_Lengkap" class="form-control form-input" placeholder="Nama Lengkap">
            </div>

            <div class="mb-3">
                <input type="email" name="Email" class="form-control form-input" placeholder="Email">
            </div>

            <div class="mb-3">
                <input type="password" name="Password" class="form-control form-input" placeholder="Password">
            </div>

            <!-- Upload KTP -->
            <div class="mb-4 position-relative">
                <a href="{{ url('/upload-ambil-foto') }}" class="text-decoration-none">
                    <div class="form-input d-flex justify-content-between align-items-center text-muted">
                        <span>
                            @if(session('ktp_temp'))
                                Foto KTP sudah diupload
                            @else
                                Upload KTP
                            @endif
                        </span>
                        <i class="bi bi-card-image fs-5 text-dark"></i>
                    </div>
                </a>
            </div>


            <!-- Tombol Lanjut buka modal -->
            <button type="button" class="btn btn-lanjut rounded-pill px-4 py-2 float-end" data-bs-toggle="modal"
                data-bs-target="#otpModal">
                Lanjut
            </button>
        </form>

    </div>

    <!-- =====================
       MODAL OTP
  ====================== -->
    <div class="modal fade" id="otpModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 text-center"
                style="background-color:#fff; max-width:330px; margin:auto;">
                <h6 class="fw-bold mb-3">Masukan OTP</h6>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <input type="text" maxlength="1" class="form-control text-center"
                        style="width:45px; height:45px; border-radius:10px; background:#e9e9e9;">
                    <input type="text" maxlength="1" class="form-control text-center"
                        style="width:45px; height:45px; border-radius:10px; background:#e9e9e9;">
                    <input type="text" maxlength="1" class="form-control text-center"
                        style="width:45px; height:45px; border-radius:10px; background:#e9e9e9;">
                    <input type="text" maxlength="1" class="form-control text-center"
                        style="width:45px; height:45px; border-radius:10px; background:#e9e9e9;">
                </div>

                <button type="submit"
                        form="registerForm"
                        class="btn btn-lanjut rounded-pill px-4 py-2 mx-auto"
                        style="width:160px;">
                    Lanjut
                </button>

            </div>
        </div>
    </div>
    <script>

        // --- Simpan draft form register di browser ---
        const fields = ['NIK', 'Nama_Lengkap', 'Email', 'Password'];

        // Load draft saat halaman dibuka
        fields.forEach(f => {
            if (sessionStorage.getItem(f)) {
                document.getElementsByName(f)[0].value = sessionStorage.getItem(f);
            }
        });

        // Simpan setiap kali user mengetik
        fields.forEach(f => {
            document.getElementsByName(f)[0].addEventListener('input', function () {
                sessionStorage.setItem(f, this.value);
            });
        });

        // jika ada foto KTP dari session Laravel, isi ke hidden
        @if(session('ktp_temp'))
            document.getElementById('fotoKTPhidden').value = "{{ session('ktp_temp') }}";
        @endif
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
