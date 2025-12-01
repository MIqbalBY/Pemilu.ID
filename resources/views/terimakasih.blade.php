<!--
  Project : Pemilu.ID Terimakasih Form Page
  Description : Simple mobile landing screen (Sign In & Register)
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

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
<link rel="stylesheet" href="{{ asset('style.css') }}">
<link rel="stylesheet" href="{{ asset('maps.css') }}">

    <style>
        .card-form {
            background: white;
            border-radius: 24px;
            padding: 25px;
            max-width: 380px;
            width: 100%;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 2;
        }

        .btn-warning {
            background-color: #F8D64E;
            border: none;
            font-weight: 500;
        }

        .btn-warning:hover {
            background-color: #e8c841;
        }
    </style>
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="card-form text-center">
        <h2 class="fw-bold mb-3">Terima Kasih</h2>
        <p class="mb-4">Kami akan memberitahu Anda jika pemindahan lokasi disetujui.</p>
        <div class="text-end">
            <a href="{{ url('/home') }}" class="btn btn-warning rounded-pill px-4 shadow-sm">Tutup</a>
        </div>
    </div>
<script>
    // Hapus TPS_Tujuan setelah berhasil submit form
    localStorage.removeItem("TPS_Tujuan");
</script>

</body>

</html>
