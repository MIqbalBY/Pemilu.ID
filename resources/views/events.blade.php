<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kegiatan | Pemilu.ID</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body class="events-body">
  <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center" style="z-index:10;">
    <a href="{{ route('home') }}" class="text-dark fs-5 d-flex align-items-center">
      <i class="bi bi-chevron-left"></i><span class="visually-hidden">Kembali</span>
    </a>
    <div class="d-flex align-items-center gap-3">
      <a href="{{ url('/inbox') }}" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
      <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <div class="events-wrapper container py-3">
    <h1 class="events-hero text-center">Kegiatan</h1>
    <div class="events-divider"></div>

    <!-- Sedang berlangsung -->
    <h2 class="events-section-title">Kegiatan yang sedang berlangsung</h2>
    @forelse($ongoing as $e)
      <div class="event-row mb-3">
        <div class="event-chip">
          <div class="ms-1">
            <div class="event-name">{{ $e->Nama_Event }}</div>
            <div class="event-date text-muted small">
              {{ \Carbon\Carbon::parse($e->Waktu_Event)->translatedFormat('l, d F Y') }}
            </div>
          </div>
        </div>
        <a href="{{ route('events.scan', $e->ID_Event) }}" class="scan-btn scan-btn--active">Scan</a>
      </div>
    @empty
      <p class="text-white-50">Tidak ada event berlangsung.</p>
    @endforelse

    <!-- Akan datang -->
    <h2 class="events-section-title mt-4">Kegiatan yang akan datang</h2>
    @forelse($upcoming as $e)
      <div class="event-row mb-3">
        <div class="event-chip">
          <div class="ms-1">
            <div class="event-name">{{ $e->Nama_Event }}</div>
            <div class="event-date text-muted small">
              {{ \Carbon\Carbon::parse($e->Waktu_Event)->translatedFormat('l, d F Y') }}
            </div>
          </div>
        </div>
        <span class="scan-btn scan-btn--disabled">Scan</span>
      </div>
    @empty
      <p class="text-white-50">Belum ada event mendatang.</p>
    @endforelse

    <!-- Sudah lewat -->
    <h2 class="events-section-title mt-4">Kegiatan yang sudah lewat</h2>
    @forelse($past as $e)
      <div class="event-row mb-3">
        <div class="event-chip w-100">
          <div class="ms-1">
            <div class="event-name">{{ $e->Nama_Event }}</div>
            <div class="event-date text-muted small">
              {{ \Carbon\Carbon::parse($e->Waktu_Event)->translatedFormat('l, d F Y') }}
            </div>
          </div>
        </div>
      </div>
    @empty
      <p class="text-white-50">Belum ada riwayat.</p>
    @endforelse
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
