<!--
  Project : Pemilu.ID Ganti TPS Form Page
  Description : Simple mobile form ganti tps (relokasi TPS)
  Created by : Kayla Putri Maharani
  NRP : 5026231158
  Date : 3/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pemilu.ID</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="maps.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

<div class="card-form">
    <form action="{{ route('relokasi.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Lokasi Awal -->
        <label class="fw-semibold mb-2">TPS Saat Ini</label>
        <input type="text"
               name="ID_TPS_Awal"
               class="form-control form-input mb-3"
               value="{{ $tpsAwal ?? 'Tidak ditemukan' }}"
               readonly>

        <!-- Lokasi Tujuan -->
        <label class="fw-semibold mb-2">TPS Baru (Tujuan)</label>
        <div class="position-relative mb-3">
            <input type="text"
                   name="ID_TPS"
                   id="tpsTujuanInput"
                   class="form-control form-input"
                   placeholder="Pilih TPS tujuan"
                   required>
            <i class="bi bi-search search-icon"></i>
        </div>

        <!-- Alasan -->
        <label class="fw-semibold mb-2">Alasan Relokasi</label>
        <textarea class="form-control textarea-input mb-3"
                  name="alasan"
                  rows="4"
                  placeholder="Tuliskan alasan pengajuan pindah TPS"
                  required></textarea>

        <!-- Dokumen -->
        <label class="fw-semibold mb-2">Dokumen Pendukung (PDF/JPG/PNG)</label>
        <div class="file-box mb-4 text-center"
            onclick="document.getElementById('file-input').click()">
            <i class="bi bi-upload"></i>
            <span id="file-name">Add file</span>  <!-- ← teks akan berubah -->
        </div>
        <input type="file" id="file-input" name="dokumen" hidden required>

        <button type="submit" class="btn btn-kirim float-end">Kirim</button>
    </form>
</div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

        const tpsTujuan = localStorage.getItem("TPS_Tujuan");
        if (tpsTujuan) {
            document.getElementById("tpsTujuanInput").value = tpsTujuan;
        }

        // =========== FILE NAME PREVIEW LOGIC ===========
        const fileInput = document.getElementById("file-input");
        const fileNameLabel = document.getElementById("file-name");

        fileInput.addEventListener("change", function () {
            if (fileInput.files.length > 0) {
                fileNameLabel.textContent = fileInput.files[0].name;
            } else {
                fileNameLabel.textContent = "Add file";
            }
        });
    });

    </script>
</body>
</html>
