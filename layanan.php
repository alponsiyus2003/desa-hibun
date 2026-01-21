<?php
session_start();
include('config/db.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Pengarsipan | Desa Pancaroba</title>
    <link rel="icon" type="image/png" href="assets/img/logo-desa.png" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/remixicon.css">


    <style>
        h3 {
            font-family: 'Poppins', sans-serif;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Style untuk card agar ukuran seragam */
        .card {
            min-height: 200px;
            /* Atur tinggi minimum sesuai kebutuhan */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .card-title {
            margin-top: 1rem;
        }

        /* Optional: menambahkan padding agar card terlihat lebih baik */
        .card-body {
            padding: 1.5rem;
        }
    </style>
</head>

<body>
    <header id="header" class="fixed-top d-flex align-items-center bg-dark">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <a href="assets/img/logo-desa.png" title="Kab Sanggau">
                    <img src="assets/img/logo-desa.png" alt="" class="img-fluid">
                </a>
            </div>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link" href="index.php">Home</a></li>
                    <li><a class="nav-link" href="login-desa/index.php">Administrasi</a></li>
                    <li><a class="nav-link active" href="layanan.php">Pelayanan</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
        </div>
    </header>
    <br>
    <br>
    <br>
    <br>
    <div class="container mt-4 shadow">
        <br>
        <h3 class="text-center mb-4 mt-2">Layanan Desa Pancaroba</h3>
        <div class="row justify-content-center row-cols-1 row-cols-md-5 g-4 mt-4 text-center">
            <div class="col">
                <a href="layanan/surat-usaha/index.php" class="text-decoration-none">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <i class="ri-briefcase-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Usaha</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="layanan/sk-skck/index.php" class="text-decoration-none">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <i class="ri-file-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan SKCK</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="layanan/skt-mampu/index.php" class="text-decoration-none">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <i class="ri-file-text-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Tidak Mampu</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="layanan/surat-kematian/index.php" class="text-decoration-none">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <i class="ri-information-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Kematian</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="layanan/sk-domisili/index.php" class="text-decoration-none">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <i class="ri-map-pin-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Domisili</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="layanan/sk-pengantar/index.php" class="text-decoration-none">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <i class="ri-map-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Pengantar RT/RW</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col mb-4">
                <a href="layanan/sk-tanah/index.php" class="text-decoration-none">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <i class="ri-map-pin-fill" style="font-size: 48px;"></i>
                            <h5 class="card-title mt-2">Surat Keterangan Tanah</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>