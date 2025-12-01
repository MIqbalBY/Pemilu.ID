<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Scan Disetujui | Pemilu.ID</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <style>
    .ok-title{color:#fff;font-size:34px;font-weight:900;text-align:center;line-height:1.3;margin:8px 18px 18px}
    .ok-emoji{font-size:96px;line-height:1}
  </style>
</head>

<body class="scan-body" style="font-family:'Outfit',sans-serif;">
  <div class="page-texture-scan"></div>

  <nav class="navbar bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center">
    <a href="{{ route('events.index') }}" class="text-dark fs-5 d-flex align-items-center"><i class="bi bi-chevron-left"></i></a>
    <div class="d-flex align-items-center gap-3">
      <a href="{{ url('/inbox') }}" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
      <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <main class="d-flex flex-column justify-content-center align-items-center text-center" style="min-height: calc(100vh - 56px);">
    <div class="ok-title">Silahkan<br>Lanjut Proses<br>Pemilihan</div>
    <div class="ok-emoji">👍</div>
  </main>

  <script>
    setTimeout(function(){ window.location.href = @json($nextUrl); }, 1800);
  </script>
</body>
</html>
