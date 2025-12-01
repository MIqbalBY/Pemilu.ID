<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Scan QR | Pemilu.ID</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body class="scan-body" style="font-family:'Outfit',sans-serif;">
  <div class="page-texture-scan"></div>

  <nav class="navbar bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center">
    <a href="{{ route('events.index') }}" class="text-dark fs-5 d-flex align-items-center">
      <i class="bi bi-chevron-left me-1"></i><span class="visually-hidden">Kembali</span>
    </a>
    <div class="d-flex align-items-center gap-3">
      <a href="{{ url('/inbox') }}" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
      <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <main class="scan-wrapper d-flex flex-column justify-content-center align-items-center text-center">
    <h1 class="scan-title">
      Scan QR untuk menggunakan<br class="d-sm-none">
      hak pilih pada <span class="scan-accent">{{ $event->Nama_Event }}</span>
    </h1>

    <section class="qr-card mx-auto">
      <img src="{{ asset('img/QR.png') }}" alt="QR Code" class="qr-img">
    </section>
  </main>

  <script>
    setTimeout(function(){ window.location.href = @json($nextUrl); }, 3000);
  </script>
</body>
</html>
