<?php /** Header partial for home view */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <!-- Bootstrap CSS (lokal: public/assets/boostrap5/) -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/css/bootstrap.css') ?>">

    <!-- Konfigurasi Font Inter -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        /* kecilkan ukuran video container agar sesuai layout bootstrap */
        #preview { width: 100%; height: auto; transform: scaleX(-1); }
    </style>

    <!-- Library ZXing-JS untuk QR Code Scanning -->
    <script src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>
</head>
<body>
    <!-- HEADER (Dark Blue Bar) -->
    <header class=" text-white py-2" style="background-color: rgba(4, 56, 115, 1);">
        <div class="container d-flex align-items-center justify-content-between" style="background-color: rgba(4, 56, 115, 1);">
            <div class="d-flex align-items-center">
                <img src="" alt="" style="height:36px;" class="me-2">
                <div class="h5 mb-0">Dinas</div>
            </div>
            <a href="<?= base_url('login') ?>" class="btn btn-primary">Login</a>
        </div>
    </header>
