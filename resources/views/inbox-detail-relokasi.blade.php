<!--
  Project     : Pemilu.ID 
  Description : Inbox Detail Relokasi Page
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
    .text-yellow {
        color: #F7D44F !important; /* Warna kuning */
    }
    .approval-icon {
        font-size: 10rem; /* Ukuran ikon jempol */
        color: white;
    }
  </style>
</head>
<body style="background-color:#0046AD; background-image:url('{{ asset('img/texture.png') }}'); background-size:cover; background-repeat:no-repeat;">

  <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative">
    <a href="{{ route('inbox') }}" class="text-dark fs-4"><i class="bi bi-arrow-left"></i></a>
    <div class="d-flex align-items-center gap-3">
      <div class="position-relative"> <i class="bi bi-envelope-fill fs-5"></i> </div>
      <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <section class="container mt-4 text-center text-white">
    
    {{-- Teks dinamis dari database (menggunakan HTML) --}}
    <h3 class="fw-bold mb-3" style="line-height: 1.5;">
        {!! $message->Isi_Pesan !!}
    </h3>

    {{-- Ikon Jempol (Statis) --}}
    <div class="my-4">
        <i class="bi bi-hand-thumbs-up-fill approval-icon"></i>
    </div>

    <div class="mt-4 text-end px-3">
        <p class="fw-semibold mb-2">Mengetahui, Kepala KPU Jawa Timur</p>
        
        {{-- Ganti 'img/ttd_ketua.png' dengan path gambar tanda tangan Anda --}}
        <img src="{{ asset('img/tandatangan.png') }}" 
             alt="Tanda Tangan" 
             {{-- 
               Style diubah: 
               - 'margin: 0 auto' (tengah) diganti menjadi 
               - 'margin-left: auto; margin-right: 0;' (rata kanan) 
             --}}
             style="width: 160px; height: auto; display: block; margin-left: auto; margin-right: 0;">
        
        <p class="fw-semibold mt-2">Dwayne Johnson</p>
    </div>

  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>