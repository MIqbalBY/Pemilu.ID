<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('profile.css') }}">
</head>

<body class="home-body">

    {{-- Navbar --}}
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center">
        <a href="{{ route('profile.edit') }}" class="text-dark fs-5"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/inbox') }}" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
            <a href="{{ route('profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
        </div>
    </nav>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="bg-white p-4 rounded-4 shadow" style="width: 90%; max-width: 400px;">

            <h5 class="fw-bold text-center mb-4" style="font-family:'Outfit';">
                Password Untuk Lanjut
            </h5>

            @if ($errors->has('Password'))
                <div class="alert alert-danger py-2" style="font-size:0.85rem;">
                    {{ $errors->first('Password') }}
                </div>
            @endif

            <form action="{{ route('profile.confirm.post') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <input type="password"
                           name="Password"
                           class="form-control rounded-pill px-3"
                           style="font-family:'Outfit';"
                           placeholder="********">
                </div>

                <button type="submit"
                        class="btn btn-yellow w-100 rounded-pill"
                        style="font-family:'Outfit';">
                    Lanjut
                </button>
            </form>

        </div>
    </div>

</body>
</html>
