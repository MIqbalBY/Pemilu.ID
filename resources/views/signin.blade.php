<!--
  Project     : Pemilu.ID Sign In Page
  Description : Simple mobile login screen (NIK, Email, Password form)
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
  Date        : 3/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
    .btn-lanjut-grey:disabled {
        background-color: #BDBDBD !important;
        color: #000000 !important;
        opacity: 1 !important;
        border: none !important;
    }

    /* warna tombol saat sudah aktif */
    .btn-lanjut-yellow {
        background-color: #F7D44F !important;
        border: none !important;
        color: #000 !important;
    }
</style>

</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="login-card p-4 rounded-4 shadow-lg text-start">
        <h5 class="fw-bold mb-3">Masuk</h5>
            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                <!-- NIK -->
                <div class="mb-3">
                    <input type="text" name="NIK" id="nikInput" class="form-control form-input"
                        placeholder="NIK" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <input type="email" name="Email" id="emailInput" class="form-control form-input"
                        placeholder="Email" required>
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <input type="password" name="Password" id="passwordInput" class="form-control form-input"
                        placeholder="Password" required>
                </div>

                <!-- Lupa Password -->
                <p class="fw-bold small mb-3" style="cursor:pointer;"
                onclick="window.location.href='{{ route('password.request') }}'">
                    Lupa Password ?
                </p>

                <!-- BUTTON -->
                <button type="submit"
                        id="submitBtn"
                        class="btn btn-lanjut-grey rounded-pill w-100 py-2"
                        disabled>
                    Lanjut
                </button>
            </form>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const nikInput = document.getElementById('nikInput');
        const emailInput = document.getElementById('emailInput');
        const passwordInput = document.getElementById('passwordInput');
        const submitBtn = document.getElementById('submitBtn');

        function validateForm() {
            const nikFilled = nikInput.value.trim() !== "";
            const emailFilled = emailInput.value.trim() !== "";
            const passwordFilled = passwordInput.value.trim() !== "";

            if (nikFilled && emailFilled && passwordFilled) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-lanjut-grey');
                submitBtn.classList.add('btn-lanjut-yellow');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-lanjut-grey');
                submitBtn.classList.remove('btn-lanjut-yellow');
            }
        }

        nikInput.addEventListener('input', validateForm);
        emailInput.addEventListener('input', validateForm);
        passwordInput.addEventListener('input', validateForm);
    </script>
</body>
</html>
