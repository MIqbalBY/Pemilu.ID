<!--
  Project     : Pemilu.ID Maps Page
  Description : Tampilan lokasi TPS dengan detail (Dinamis)
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Lokasi | Pemilu.ID</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
</head>

<body class="home-body" style="font-family: 'Outfit', sans-serif;">

    <!-- NAVBAR -->
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative" style="z-index:10;">
        <a href="/home" class="text-dark fs-5"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-3">
            <a href="/inbox" class="position-relative text-dark fs-5">
                <i class="bi bi-envelope-fill"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">1</span>
            </a>
            <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
        </div>
    </nav>

    <!-- MAP -->
    <div class="position-relative w-100" id="mapContainer" style="height: 100vh; overflow: hidden;">

        <iframe id="mapsIframe"
            src="https://www.google.com/maps?q=-7.2574719,112.7520883&hl=id&z=15&output=embed"
            class="w-100 h-100 border-0" allowfullscreen="" loading="lazy">
        </iframe>

        <!-- SEARCH -->
        <div class="position-absolute top-0 start-50 translate-middle-x mt-4 w-100 px-4" style="z-index:20;">
            <div class="input-group shadow-sm rounded-pill overflow-hidden">
                <input type="text" id="searchInput" class="form-control border-0 ps-3" placeholder="Cari TPS" aria-label="Cari TPS">
                <button class="btn btn-light border-0" id="searchBtn"><i class="bi bi-search"></i></button>
            </div>
        </div>

        <!-- TPS DETAIL CARD -->
        <div id="tpsDetailCard" class="position-absolute bottom-0 start-0 end-0 bg-white rounded-top-4 shadow-lg p-0"
             style="transform: translateY(100%); transition: transform 0.3s ease; z-index:30;">

            <div class="p-3" id="tpsDetailHeader" style="cursor: grab;">
                <div class="d-flex flex-column align-items-center mb-2">
                    <div class="bg-secondary rounded-pill" style="width:40px;height:4px;opacity:0.4;"></div>
                </div>
                <h2 class="h5 mb-0" id="namaTPS">TPS</h2>
            </div>

            <div class="p-3 overflow-auto d-flex gap-2 flex-nowrap" style="overflow-y:hidden;" id="fotoList"></div>

            <div class="d-flex justify-content-between align-items-start gap-3 p-3">
                <div class="small text-muted" id="alamatTPS">Alamat TPS</div>
                <button id="btnPindah" class="btn btn-warning fw-medium rounded-pill px-4 shadow-sm text-dark">
                    Pindah
                </button>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- MAIN LOGIC -->
    <script>
        const card = document.getElementById('tpsDetailCard');
        const header = document.getElementById('tpsDetailHeader');

        let startY = 0;
        let currentY = 0;
        let isDragging = false;

        // ⬇⬇⬇ FIX 1: BUAT VARIABLE GLOBAL selectedTPS
        let selectedTPS = null;

        function showTPSDetail() {
            card.style.transform = 'translateY(0)';
        }

        function hideTPSDetail() {
            card.style.transform = 'translateY(100%)';
        }

        // SEARCH EVENTS
        document.getElementById('searchBtn').addEventListener('click', searchTPS);
        document.getElementById('searchInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') searchTPS();
        });

        function searchTPS() {
            const keyword = document.getElementById('searchInput').value.trim();
            if (!keyword) return;

            fetch(`/maps/search-tps?q=` + keyword)
                .then(res => res.json())
                .then(response => {

                    if (response.status === 'not_found') {
                        alert("TPS tidak ditemukan!");
                        return;
                    }

                    const tps = response.data;

                    // ⬇⬇⬇ FIX 2: SIMPAN TPS YANG DIPILIH
                    selectedTPS = tps.ID_TPS;

                    document.getElementById('namaTPS').textContent = tps.Nama_TPS;
                    document.getElementById('alamatTPS').textContent = tps.Alamat_TPS;

                    document.getElementById("mapsIframe").src =
                        `https://www.google.com/maps?q=${tps.Latitude},${tps.Longitude}&hl=id&z=17&output=embed`;

                    fetch(`/maps/tps-foto/${tps.ID_TPS}`)
                        .then(r => r.json())
                        .then(fotoRes => {
                            const fotoList = document.getElementById('fotoList');
                            fotoList.innerHTML = '';

                            fotoRes.data.forEach(f => {
                                fotoList.innerHTML += `
                                    <div class="flex-shrink-0">
                                        <img src="${f.URL_Foto}" class="rounded-3 img-fluid"
                                            style="width:180px;height:180px;object-fit:cover;">
                                    </div>
                                `;
                            });

                            showTPSDetail();
                        });
                });
        }

        // ⬇⬇⬇ FIX 3: FUNGSI PINDAH
        document.getElementById('btnPindah').addEventListener('click', function () {
            if (!selectedTPS) {
                alert("Silakan pilih TPS terlebih dahulu");
                return;
            }

            // SIMPAN localStorage
            localStorage.setItem("TPS_Tujuan", selectedTPS);

            // CEK APAKAH SUDAH TERSIMPAN (debug)
            console.log("TPS_Tujuan tersimpan:", localStorage.getItem("TPS_Tujuan"));

            // REDIRECT
            window.location.href = "/ganti-tps";
        });

        // DRAG LOGIC
        header.addEventListener('touchstart', startDrag, { passive: true });
        header.addEventListener('touchmove', onDrag, { passive: true });
        header.addEventListener('touchend', endDrag);

        header.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', onDrag);
        document.addEventListener('mouseup', endDrag);

        function startDrag(e) {
            isDragging = true;
            startY = e.type === "touchstart" ? e.touches[0].clientY : e.clientY;
            card.style.transition = "none";
        }

        function onDrag(e) {
            if (!isDragging) return;

            currentY = e.type === "touchmove" ? e.touches[0].clientY : e.clientY;

            const deltaY = currentY - startY;

            if (deltaY > 0) {
                card.style.transform = `translateY(${deltaY}px)`;
            }
        }

        function endDrag() {
            if (!isDragging) return;

            isDragging = false;
            card.style.transition = "transform 0.3s ease";

            const deltaY = currentY - startY;

            if (deltaY > 100) hideTPSDetail();
            else showTPSDetail();
        }
    </script>

</body>
</html>
