<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Profil</title>

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- CSS project -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('profile.css') }}">
</head>

<body class="home-body">

    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center">
        <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/inbox') }}" class="text-dark fs-5"><i class="bi bi-envelope-fill"></i></a>
            <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
        </div>
    </nav>

    <!-- Card -->
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="bg-white p-4 rounded-4 shadow" style="width: 90%; max-width: 400px;">

            <h5 id="pageTitle" class="fw-bold text-center mb-4" style="font-family:'Outfit';">
                Upload/Ambil Foto Profil
            </h5>

            {{-- Error validasi --}}
            @if ($errors->has('photo'))
                <div class="alert alert-danger py-2" style="font-family:'Outfit'; font-size:0.85rem;">
                    {{ $errors->first('photo') }}
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('profile.photo.post') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                @csrf
                <input type="hidden" name="photo_data" id="photoData">
                {{-- STATE 1: Kotak hijau upload --}}
                <label id="uploadArea"
                       class="w-100 text-center rounded-4 p-4 mb-3"
                       style="border: 3px solid #70A898; cursor:pointer; font-family:'Outfit';">
                    <input type="file"
                           name="photo"
                           id="photoInput"
                           accept="image/*"
                           class="d-none">

                    {{-- Placeholder awal --}}
                    <div id="uploadPlaceholder">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                        <div class="mt-2 text-secondary fw-medium">Upload file</div>
                    </div>
                </label>

                {{-- STATE 2: Preview bulat + nama file (hidden dulu) --}}
                <div id="adjustWrapper" style="display:none;" class="text-center mb-3">
                    <div style="
                            width: 260px;
                            height: 260px;
                            border-radius: 50%;
                            overflow: hidden;
                            margin: 0 auto 16px;
                            border: 4px solid #000;">
                        <img id="photoPreview"
                             src="#"
                             alt="Preview foto"
                             style="width:100%; height:100%; object-fit:cover;">
                    </div>

                    <div id="filePill"
                         class="rounded-pill px-3 py-2 d-flex align-items-center justify-content-between mx-auto"
                         style="border: 2px solid #000; max-width: 320px; font-family:'Outfit'; cursor:pointer;">
                        <span id="fileName" class="text-muted" style="font-size:0.9rem;">
                            Foto Profil
                        </span>
                        <i class="bi bi-upload fs-5"></i>
                    </div>
                </div>

                {{-- Tombol SIMPAN (hidden dulu) --}}
                <button type="submit"
                        id="saveButton"
                        class="btn btn-yellow w-100 rounded-pill mb-3"
                        style="display:none; font-family:'Outfit';">
                    Simpan
                </button>
            </form>

            {{-- Divider --}}
            <div id="dividerRow" class="d-flex align-items-center gap-2 mb-3 mt-2">
                <div class="flex-grow-1" style="border-bottom:2px solid #000;"></div>
                <span class="fw-bold" style="font-family:'Outfit'; color:#0D0D2B;">atau</span>
                <div class="flex-grow-1" style="border-bottom:2px solid #000;"></div>
            </div>

            {{-- Tombol Ambil foto --}}
            <a id="takePhotoBtn"
               href="{{ url('/camera-profile') }}"
               class="w-100 d-block text-center py-3 rounded-pill fw-bold"
               style="background:#DFF5E7; color:#2E7D6D; font-family:'Outfit'; text-decoration:none;">
                <i class="bi bi-camera fs-5 me-2"></i>
                Ambil foto
            </a>

        </div>
    </div>

    <script>
    const photoInput        = document.getElementById('photoInput');
    const uploadArea        = document.getElementById('uploadArea');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const adjustWrapper     = document.getElementById('adjustWrapper');
    const photoPreview      = document.getElementById('photoPreview');
    const saveButton        = document.getElementById('saveButton');
    const fileNameSpan      = document.getElementById('fileName');
    const pageTitle         = document.getElementById('pageTitle');
    const dividerRow        = document.getElementById('dividerRow');
    const takePhotoBtn      = document.getElementById('takePhotoBtn');
    const filePill          = document.getElementById('filePill');
    const photoDataInput    = document.getElementById('photoData');

    // klik pill nama file → ganti foto lagi
    filePill.addEventListener('click', () => photoInput.click());

    // ketika pilih file dari galeri
    photoInput.addEventListener('change', function (e) {
        const file = e.target.files[0];

        // kalau batal pilih
        if (!file) {
            uploadArea.style.display        = 'block';
            uploadPlaceholder.style.display = 'block';
            adjustWrapper.style.display     = 'none';
            saveButton.style.display        = 'none';
            dividerRow.style.display        = 'flex';
            if (takePhotoBtn) takePhotoBtn.style.display = 'block';
            pageTitle.innerText             = 'Upload/Ambil Foto Profil';
            photoDataInput.value            = '';   // kosongkan foto_data
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            photoPreview.src = event.target.result;

            // state Sesuaikan Foto
            pageTitle.innerText             = 'Sesuaikan Foto';
            uploadArea.style.display        = 'none';
            uploadPlaceholder.style.display = 'none';
            adjustWrapper.style.display     = 'block';
            saveButton.style.display        = 'block';
            dividerRow.style.display        = 'none';
            if (takePhotoBtn) takePhotoBtn.style.display = 'none';

            fileNameSpan.textContent = file.name;

            // kalau dari file biasa, pastikan photo_data kosong (supaya backend pakai file)
            photoDataInput.value = '';
        };
        reader.readAsDataURL(file);
    });

    // ===== FOTO DARI KAMERA (localStorage.fotoProfil) =====
    const savedCameraPhoto = localStorage.getItem('fotoProfil');

    if (savedCameraPhoto) {
        // tampilkan langsung di state Sesuaikan Foto
        pageTitle.innerText             = 'Sesuaikan Foto';
        uploadArea.style.display        = 'none';
        uploadPlaceholder.style.display = 'none';
        adjustWrapper.style.display     = 'block';
        saveButton.style.display        = 'block';
        dividerRow.style.display        = 'none';
        if (takePhotoBtn) takePhotoBtn.style.display = 'none';

        photoPreview.src       = savedCameraPhoto;
        fileNameSpan.textContent = 'Foto dari Kamera';

        // simpan ke hidden input untuk dikirim ke backend
        photoDataInput.value = savedCameraPhoto;

        // hapus dari localStorage supaya tidak muncul terus
        localStorage.removeItem('fotoProfil');
    }
</script>


</body>
</html>
