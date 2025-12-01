<!-- 
  Project : Pemilu.ID Landing Page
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

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">

    <!-- Main Styles -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="container text-center">
        <!-- Logo -->
        <img src="{{ asset('img/logo.png') }}" alt="Pemilu Logo" class="logo mb-4">

        <!-- Title -->
        <h3 class="fw-bold title-text">
            <span class="text-warning">Pemilu</span><span class="text-white">.ID</span>
        </h3>

        <!-- Buttons -->
        <div class="d-grid gap-3 mt-4 px-5">
            <a href="{{ url('/signin') }}" class="btn btn-signin rounded-pill py-2">Sign In</a>
            <a href="{{ url('/register') }}" class="btn btn-register rounded-pill py-2">Register</a>
        </div>
    </div>

</body>
</html>