{{-- 
  Project     : Pemilu.ID – Scan Pop Up (Password)
  Description : Pop up/password gate sebelum ke Event Page (mock, no DB)
  By          : QB (branch Iqbal-(103))
--}}

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Password Untuk Lanjut | Pemilu.ID</title>

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  {{-- Google Font – Outfit biar match mockup --}}
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --brand-blue: #0a5ad1;
      --brand-yellow: #ffcc33;
      --card-bg: #ffffff;
      --bg-pattern: #0a47a0;
    }
    body {
      font-family: 'Outfit', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
      background:
        radial-gradient(1200px 600px at 50% -200px, #0e6bff 0%, #0b4fcc 35%, #0839a4 70%, #062b86 100%);
      min-height: 100vh;
      margin: 0;
      display: grid;
      place-items: center;
      color: #0b1830;
    }
    .sheet {
      width: min(480px, 92vw);
      background: var(--card-bg);
      border-radius: 24px;
      box-shadow: 0 18px 60px rgba(0,0,0,.25);
      padding: 22px 20px;
    }
    .topbar {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 4px;
    }
    .back-btn {
      width: 40px; height: 40px;
      border-radius: 50%;
      display: grid; place-items: center;
      background: #f1f3f7;
      color: #1a2a44;
      text-decoration: none;
    }
    .title {
      font-size: 18px; font-weight: 700; letter-spacing:.2px;
    }
    .muted {
      color: #6b7b96; font-size: 13.5px;
    }
    .pill {
      background: #eef4ff; color: #0a47a0;
      border-radius: 999px; font-size: 12px;
      padding: 6px 10px; font-weight: 600;
    }
    .input-wrap {
      position: relative;
    }
    .eye {
      position: absolute; right: 12px; top: 50%;
      transform: translateY(-50%);
      border: 0; background: transparent; color: #6b7b96;
    }
    .btn-brand {
      background: var(--brand-yellow);
      border: 0; color: #1a1a1a; font-weight: 700;
      width: 100%; border-radius: 14px; padding: 12px 14px;
    }
    .hint {
      font-size: 12.5px; color: #6b7b96;
    }
    .error {
      font-size: 12.5px; color: #c02929;
    }
  </style>
</head>

<body>
  <main class="sheet">
    {{-- Topbar ala mobile --}}
    <div class="topbar">
      <a href="{{ url('/home') }}" class="back-btn" aria-label="Kembali">
        <i class="bi bi-chevron-left"></i>
      </a>
      <div>
        <div class="title">Password Untuk Lanjut</div>
        <div class="muted">Masukkan password kamu untuk menuju halaman Kegiatan.</div>
      </div>
      <div class="ms-auto pill d-none d-sm-inline">Secure Step</div>
    </div>

    {{-- Flash message (mock) --}}
    @if (session('ok'))
      <div class="alert alert-success py-2 px-3 mb-3">
        {{ session('ok') }}
      </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('scan.password.submit') }}" class="mt-3">
      @csrf

      <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Password</label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="********"
            minlength="6"
            required
            autocomplete="current-password">
          <button type="button" class="eye" onclick="togglePwd()">
            <i class="bi bi-eye"></i>
          </button>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2">
          <span class="hint">Diminta sekali sebelum Scan QR.</span>
          <a href="{{ url('/signin') }}" class="small text-decoration-none">Lupa password?</a>
        </div>
      </div>

      <button class="btn btn-brand mt-2" type="submit">
        Lanjut
      </button>
    </form>
  </main>

  <script>
    function togglePwd() {
      const el = document.getElementById('password');
      const icon = event.currentTarget.querySelector('i');
      if (el.type === 'password') { el.type = 'text'; icon.className='bi bi-eye-slash'; }
      else { el.type = 'password'; icon.className='bi bi-eye'; }
    }
  </script>
</body>
</html>
