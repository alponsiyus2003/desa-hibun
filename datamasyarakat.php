<?php
session_start();
include('config/db.php');

$query = "
SELECT sku.no_surat AS no_surat, sku.nama_lengkap AS nama_pengaju, sku.tempat_lahir AS tempat_lahir, 
sku.tanggal_lahir AS tanggal_lahir, sku.jenis_kelamin AS jenis_kelamin, sku.agama AS agama, sku.pekerjaan AS pekerjaan, 
sku.kewarganegaraan AS kewarganegaraan, sku.status_perkawinan AS status_perkawinan, sku.alamat AS alamat,
sku.no_hp AS no_hp, 'Surat Keterangan Usaha' AS jenis_surat, sku.perihal AS keterangan
FROM sku
LEFT JOIN penduduk p ON sku.id_penduduk = p.id_penduduk

UNION

SELECT skkm.no_surat AS no_surat, skkm.nama_lengkap AS nama_pengaju, skkm.tempat_lahir AS tempat_lahir, 
skkm.tanggal_lahir AS tanggal_lahir, skkm.jenis_kelamin AS jenis_kelamin, skkm.agama AS agama, skkm.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, skkm.status_perkawinan AS status_perkawinan, skkm.alamat AS alamat,
skkm.no_hp AS no_hp, 'Surat Keterangan Kurang Mampu' AS jenis_surat, skkm.perihal AS keterangan
FROM skkm
LEFT JOIN penduduk p ON skkm.id_penduduk = p.id_penduduk

UNION

SELECT sk_domisili.no_surat AS no_surat, sk_domisili.nama_lengkap AS nama_pengaju, sk_domisili.tempat_lahir AS tempat_lahir, 
sk_domisili.tanggal_lahir AS tanggal_lahir, sk_domisili.jenis_kelamin AS jenis_kelamin, sk_domisili.agama AS agama, sk_domisili.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_domisili.status_perkawinan AS status_perkawinan, sk_domisili.alamat AS alamat,
sk_domisili.no_hp AS no_hp, 'Surat Keterangan Domisili' AS jenis_surat, sk_domisili.keterangan AS keterangan
FROM sk_domisili
LEFT JOIN penduduk p ON sk_domisili.id_penduduk = p.id_penduduk

UNION

SELECT skk.no_surat AS no_surat, skk.nama_lengkap AS nama_pengaju, skk.tempat_lahir AS tempat_lahir, skk.tanggal_lahir AS tanggal_lahir,
skk.jenis_kelamin AS jenis_kelamin, skk.agama AS agama, skk.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, skk.status_perkawinan AS status_perkawinan, skk.alamat AS alamat,
skk.no_hp AS no_hp, 'Surat Keterangan Kematian' AS jenis_surat, skk.keterangan AS keterangan
FROM skk
LEFT JOIN penduduk p ON skk.id_penduduk = p.id_penduduk

UNION

SELECT sk_skck.no_surat AS no_surat, sk_skck.nama_lengkap AS nama_pengaju, sk_skck.tempat_lahir AS tempat_lahir, 
sk_skck.tanggal_lahir AS tanggal_lahir, sk_skck.jenis_kelamin AS jenis_kelamin, sk_skck.agama AS agama, sk_skck.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_skck.status_perkawinan AS status_perkawinan, sk_skck.alamat AS alamat,
sk_skck.no_hp AS no_hp, 'Surat Keterangan SKCK' AS jenis_surat, sk_skck.keterangan AS keterangan
FROM sk_skck
LEFT JOIN penduduk p ON sk_skck.id_penduduk = p.id_penduduk

UNION

SELECT sk_tanah.no_surat AS no_surat, sk_tanah.nama_lengkap AS nama_pengaju, sk_tanah.tempat_lahir AS tempat_lahir, 
sk_tanah.tanggal_lahir AS tanggal_lahir, sk_tanah.jenis_kelamin AS jenis_kelamin, sk_tanah.agama AS agama, sk_tanah.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_tanah.status_perkawinan AS status_perkawinan, sk_tanah.alamat AS alamat,
sk_tanah.no_hp AS no_hp, 'Surat Keterangan TANAH' AS jenis_surat, sk_tanah.keterangan AS keterangan
FROM sk_tanah
LEFT JOIN penduduk p ON sk_tanah.id_penduduk = p.id_penduduk

UNION

SELECT sk_pengantar.no_surat AS no_surat, sk_pengantar.nama_lengkap AS nama_pengaju, sk_pengantar.tempat_lahir AS tempat_lahir, 
sk_pengantar.tanggal_lahir AS tanggal_lahir, sk_pengantar.jenis_kelamin AS jenis_kelamin, sk_pengantar.agama AS agama, sk_pengantar.pekerjaan AS pekerjaan, 
'' AS kewarganegaraan, sk_pengantar.status_perkawinan AS status_perkawinan, sk_pengantar.alamat AS alamat,
sk_pengantar.no_hp AS no_hp, 'Surat Keterangan Pengantar RT/RW' AS jenis_surat, sk_pengantar.keterangan AS keterangan
FROM sk_pengantar
LEFT JOIN penduduk p ON sk_pengantar.id_penduduk = p.id_penduduk
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Data Pengajuan Surat</title>
    <link rel="icon" type="image/png" href="assets/img/logo-desa.png" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/remixicon.css">

    <style>
        #basic-datatables {
            border-collapse: collapse;
            width: 100%;
            border-spacing: 0;
            font-family: 'Poppins', sans-serif;
        }

        #basic-datatables th,
        #basic-datatables td {
            border: 1pt solid black;
            padding: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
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
                    <li><a class="nav-link active" href="datamasyarakat.php">Data Pengajuan</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
        </div>
    </header>
    <br>
    <br>
    <br>
    <br>
    <div class="container mt-4 mb-4 shadow">
        <br>
        <h3 class="text-center mb-4 mt-2">Data Pengajuan Desa Hibun</h3>
        <div class="page-inner">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body table-bordered">
                            <table id="basic-datatables" class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th style="width: 10px;">No</th>
                                        <th>Nomor Surat</th>
                                        <th>Nama Pengaju</th>
                                        <th>Jenis Surat</th>
                                        <th>Keterangan/Perihal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr class="text-center">
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['no_surat']; ?></td>
                                            <td><?= $row['nama_pengaju']; ?></td>
                                            <td><?= $row['jenis_surat']; ?></td>
                                            <td><?= $row['keterangan']; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>