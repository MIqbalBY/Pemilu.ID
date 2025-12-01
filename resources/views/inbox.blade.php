<!-- 
  Project     : Pemilu.ID Inbox Page
  Description : Tampilan Inbox reuse style dari Home Page
  Created by  : Alexander Satryo Pinandhito
  NRP         : 5026221135
  Date        : 9/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inbox | Pemilu.ID</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>

<body style="background-color:#0046AD; background-image:url('img/texture.png'); background-size:cover; background-repeat:no-repeat;">

  <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative">
    <a href="/home" class="text-dark fs-4"><i class="bi bi-arrow-left"></i></a>
    <div class="d-flex align-items-center gap-3">
      <div class="position-relative">
        <i class="bi bi-envelope-fill fs-5"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">2</span>
      </div>
      <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
    </div>
  </nav>

  <section class="container mt-3">
    <h2 class="fw-bold text-white mb-3">Inbox</h2>

    <div class="d-flex align-items-center mb-4">
      <div class="flex-grow-1 position-relative">
        <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-dark"></i>
        <input type="text" class="form-control ps-5 rounded-pill border-0 shadow-sm" placeholder="Cari pesan...">
      </div>
      <a href="#" class="ms-3 text-white fs-4"><i class="bi bi-filter"></i></a>
    </div>
  </section>

  <section class="white-section inbox-section">
    <div class="container">
      
      <div class="d-flex flex-column gap-3">

        {{-- Loop setiap item dari $inboxList --}}
        @foreach($inboxList as $item)
          
          <a href="{{ route('inbox.show', $item->ID_Pesan) }}" class="text-decoration-none text-dark">

            {{-- Struktur HTML card Anda tetap sama --}}
            <div class="message-card d-flex align-items-center bg-white rounded-4 shadow-sm px-3 py-2 position-relative">
              
              {{-- Tampilkan dot HANYA JIKA Is_Read == 0 (false) --}}
              @if(!$item->Is_Read)
                <span class="unread-dot"></span>
              @endif

              {{-- Ambil gambar dari database --}}
              <img src="{{ asset($item->Gambar_Notif) }}" alt="Icon" class="message-icon me-3">
              
              <div>
                {{-- Ambil Pengirim dari database --}}
                <div class="fw-semibold text-dark">{{ $item->Pengirim }}</div>
                
                {{-- Ambil Subjek dari database --}}
                <div class="text-muted small">{{ $item->Subjek }}</div>
              </div>

            </div>
          
          </a> @endforeach
        {{-- Selesai loop --}}

      </div>

      </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>