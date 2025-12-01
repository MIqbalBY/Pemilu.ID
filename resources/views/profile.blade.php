<!--
  Project     : Pemilu.ID User Profile Page
  Description : Profil pengguna dengan layout dua layer (biru + putih)
  Created by  : Kellan Matthew Gulardi S. (5026231028)
  Revised by  : Kayla Putri Maharani (5026231158) Integrasi dengan fitur lainnya
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Pemilu.ID</title>

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">

    <!-- CSS project -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('profile.css') }}">

    <style>
    .success-alert {
        opacity: 1;
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        transform: translateY(0);
    }
    .success-alert.hide {
        opacity: 0;
        transform: translateY(-10px);
    }
</style>

</head>

<body class="home-body">

    {{-- Navbar --}}
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative"
         style="z-index:10;">
        <a href="{{ route('home') }}" class="text-dark fs-5">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('inbox') }}" class="position-relative text-dark fs-5">
                <i class="bi bi-envelope-fill"></i>
                {{-- Kalau mau badge jumlah inbox, bisa diaktifkan nanti --}}
                {{-- <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                      style="font-size:0.6rem;">1</span> --}}
            </a>
            <a href="{{ route('profile') }}" class="text-dark fs-5">
                <i class="bi bi-person-circle"></i>
            </a>
        </div>
    </nav>

    {{-- Alert sukses setelah update profil / foto --}}
    @if(session('success'))
    <div class="container mt-3">
        <div id="successAlert" class="alert alert-success py-2 success-alert"
             style="font-family:'Outfit'; font-size:0.9rem;">
            {{ session('success') }}
        </div>
    </div>
@endif


    {{-- HEADER Biru (Foto + Nama) --}}
    <div class="profile-header">
        <a href="{{ route('profile.photo') }}" class="profile-pic">
    @if ($user->Foto_Profil)
        <img src="{{ $user->Foto_Profil }}?v={{ strtotime($user->updated_at) }}"
             class="rounded-circle"
             style="width: 95px; height: 95px; object-fit: cover;">
    @else
        <i class="bi bi-person-fill"></i>
    @endif
</a>


        <h5 class="fw-bold text-black mt-2">
            {{ $user->Nama_Lengkap }}
        </h5>
    </div>

    {{-- Layer Putih (Data dan Tombol) --}}
    <section class="profile-section">

        <div class="info-card text-start mb-3">
            Nama : {{ $user->Nama_Lengkap }}
        </div>

        <div class="info-card text-start mb-3">
            Email : {{ $user->Email }}
        </div>

        <div class="info-card text-start mb-4">
            @php
                $nik = $user->NIK;
                if (!empty($nik) && strlen($nik) > 5) {
                    $maskedNik = substr($nik, 0, 5) . str_repeat('X', strlen($nik) - 5);
                } else {
                    $maskedNik = $nik ?: '-';
                }
            @endphp
            NIK : {{ $maskedNik }}
        </div>

        <a href="{{ route('profile.edit') }}"
           class="btn btn-yellow mb-3"
           style="font-weight: 400;">
            Edit Profile
        </a>

        <a href="{{ route('logout') }}"
           class="btn btn-red"
           style="font-weight: 300;">
            Logout
        </a>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const alertBox = document.getElementById('successAlert');

    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add('hide');
            setTimeout(() => alertBox.remove(), 700);
        }, 2500); // 2.5 detik sebelum fading
    }
</script>

</body>

</html>
