<!--
  Project     : Pemilu.ID 
  Description : Inbox Detail Page
  Created by  : Alexander Satryo Pinandhito Yudho Pratomo
  NRP         : 5026221135
  Date        : 25/11/2025 (New Update)
-->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesan | Pemilu.ID</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('style.css') }}">
  <style>
    /* Style untuk tombol Scan Kuning */
    .btn-scan {
        background-color: #F7D44F; /* Warna Kuning dari desain */
        border: none;
        font-weight: 900; /* Outfit-Black */
        color: #000;
        padding: 0.75rem 0; /* Padding vertikal */
        font-size: 1.25rem; /* Ukuran font tombol */
    }
    .btn-scan:hover {
        background-color: #eec94b;
    }
    /* Style untuk judul kuning */
    .text-yellow {
        color: #F7D44F !important; /* Warna kuning dari desain */
    }
  </style>
</head>
<body style="background-color:#0046AD; background-image:url('{{ asset('img/texture.png') }}'); background-size:cover; background-repeat:no-repeat;">

  <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative">
    <a href="{{ route('inbox') }}" class="text-dark fs-4"><i class="bi bi-arrow-left"></i></a>
    <div class="d-flex align-items-center gap-3">
      <div class="position-relative">
        <i class="bi bi-envelope-fill fs-5"></i>
      </div>
      <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <section class="container mt-3 text-center">
    {{-- Judul Halaman Sesuai Screenshot Baru --}}
    <p class="fw-bold text-white mb-0 fs-3">Anda Diundang</p>
    <h2 class="fw-bold text-yellow mb-4 fs-1">Pemilu 2024</h2>
  </section>

  <section class="container text-center">
    
    <a href="{{ asset('img/surat-pemilu-2024.png') }}" target="_blank">
    
        {{-- Gambar Undangan (Hardcoded) --}}
        <img src="{{ asset('img/surat-pemilu-2024.png') }}" class="img-fluid" alt="Dokumen Undangan">
        
    </a> {{-- <-- PERUBAHAN: Penutup <a> tag --}}
    
    <p class="text-white-50 text-center mt-2 small">Tekan gambar untuk memperbesar</p>
    
    <div class="mt-4">
        <a href="#" class="btn btn-scan rounded-pill fs-5 px-5">Scan Sekarang</a>
    </div>

  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>