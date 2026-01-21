<?php
session_start();
include '../config/db.php';

// Cek kalau belum login
if (!isset($_SESSION['admin']) || !isset($_SESSION['admin_nama'])) {
    echo "<script>
        alert('Maaf! Anda belum login!');
        window.location = '../login/index.php';
    </script>";
    exit;
}

// TAMBAHAN KODE: Ambil logo dari tabel footer
$footer_query = mysqli_query($conn, "SELECT logo, nama_desa FROM footer ORDER BY id DESC LIMIT 1");
$footer_data = mysqli_fetch_assoc($footer_query);
$logo_path = !empty($footer_data['logo']) ? '../uploads/footer/' . $footer_data['logo'] : '../assets/img/logo-desa.png';
$nama_desa = !empty($footer_data['nama_desa']) ? $footer_data['nama_desa'] : 'DESA PANCAROBA';


// -------------------------------------------------------------------------------------------------------------------------------------------------------------
// ---------------------------------------ROUTER PAGE EXPORT----------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------------------------------------------------------------------------

$page = @$_GET['page'];
$act  = @$_GET['act'];
if ($page == 'sk-edaran' && $act == 'export') { include 'modul/sk_edaran/export_docx.php'; exit; }
if ($page == 'sk-kelahiran' && $act == 'export') { include 'modul/sk_kelahiran/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='sk-izin' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/sk_izin/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='sk-kematian' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/sk_kematian/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='sk-ahliwaris' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/sk_ahliwaris/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='sk-biasa' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/sk_biasa/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='sk-undangan' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/sk_undangan/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='surat-keterangan' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/surat_keterangan/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='surat-perintah-tugas' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/surat_perintah_tugas/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='surat-notulen' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/surat_notulen/export_docx.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='mata_pencaharian' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/mata_pencaharian/export_excel.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='pendidikan' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/pendidikan/export_excel.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='etnis' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/etnis/export_excel.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='cacat' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/cacat/export_excel.php'; exit; }
if (isset($_GET['page']) && $_GET['page']=='umur' && isset($_GET['act']) && $_GET['act']=='export') { include 'modul/umur/export_excel.php'; exit; }
?>
<?php
$jumlahstrukturanggota = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM struktur_anggota"));
$jumlahberita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
$jumlahbarang = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM belanja"));
$jumlahgaleri = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM galeri"));
$jumlahpengaduan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints"));
$jumlahdusun = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dusun"));
$id_login = @$_SESSION['admin'];

$sql = mysqli_query($conn, "SELECT * FROM tb_admin WHERE id_admin = '$id_login'") or die(mysqli_error($conn));
$data = mysqli_fetch_array($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>User Admin | <?php echo strtoupper($nama_desa); ?></title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" type="image/png" href="<?php echo $logo_path; ?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
</head>

<script>
    WebFont.load({
        google: { "families": ["Lato:300,400,700,900"] },
        custom: {
            "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
            urls: ['../assets/css/fonts.min.css']
        },
        active: function() { sessionStorage.fonts = true; }
    });
</script>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/atlantis.min.css">
<link rel="stylesheet" href="../assets/css/demo.css">

</head>

<body>
    <style>
        .sidebar {
            background: linear-gradient(0deg, rgb(42, 44, 57) 0%, rgb(51, 54, 74) 100%);
        }

        .sidebar-logo {
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem 1rem;
        }

        .sidebar-logo-img {
            max-height: 100px;
            max-width: 100px;
            width: auto;
            height: auto;
            object-fit: contain;
            background: white;
            padding: 10px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

       .sidebar-logo-img:hover { transform: scale(1.05); }

        .sidebar-logo h5 {
            color: #ffffff;
            margin-top: 15px;
            margin-bottom: 0;
            font-weight: 600;
            font-size: 16px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .sidebar .nav-item:hover { background: rgb(252, 252, 252); color: #fff; }

        .sidebar .nav-primary .nav-item a,
        .sidebar .nav-primary .nav-item a i,
        .sidebar .nav-section .text-section,
        .sidebar .nav-section .sidebar-mini-icon,
        .sidebar .nav-section .sidebar-mini-icon i,
        .sidebar .nav-primary .nav-item .nav-link,
        .sidebar .nav-primary .nav-item .nav-link i,
        .sidebar .nav-primary .nav-item p,
        .sidebar .nav-primary .nav-item a span,
        .sidebar .nav-primary .nav-item a p {
            color: #ffffff !important;
        }

        .custom-modal-width { max-width: 900px; }

        /* ===== PERBAIKAN DATATABLES DI MOBILE (GLOBAL ADMIN) ===== */
        @media (max-width: 767.98px){
          div.dataTables_wrapper div.dataTables_length,
          div.dataTables_wrapper div.dataTables_filter{
            float:none !important;
            text-align:left !important;
            width:100% !important;
          }
          div.dataTables_wrapper div.dataTables_filter{ margin-top:8px; }
          div.dataTables_wrapper div.dataTables_filter input{
            width:100% !important;
            margin-left:0 !important;
          }
        }

        /* ====================== FIX HEADER MOBILE ADMIN ====================== */
        @media (max-width: 991.98px){

          /* bar atas header */
          .main-header .logo-header{
            display:flex !important;
            align-items:center !important;
            justify-content:space-between !important;
            width:100% !important;
            padding-left: 10px;
            padding-right: 10px;
          }

          /* HILANGKAN tombol sidebar versi kedua (yang bikin dobel) */
          .main-header .logo-header .nav-toggle{
            display:none !important;
          }

          /* pastikan hamburger sidebar tetap kiri */
       .main-header .logo-header .navbar-toggler.sidenav-toggler{
  margin:0 !important;
  order:1 !important;
  background: transparent !important;
  border: 0 !important;
  color: #fff !important;
}

/* paksa ikon menu atlantis jadi putih */
.main-header .logo-header .navbar-toggler.sidenav-toggler i.icon-menu{
  color:#fff !important;
}


          /* hamburger kanan (akun) */
          .main-header .logo-header .topbar-toggler{
            margin:0 !important;
            order:2 !important;
            border:0 !important;
            background:transparent !important;
            color:#fff !important;
            font-size:20px !important;
            padding:6px 10px !important;
            line-height:1 !important;
          }

          /* HILANGKAN teks judul desa di header mobile (dimanapun muncul) */
          .main-header .navbar-brand,
          .main-header .logo-header .mobile-brand{
            display:none !important;
          }

          /* sembunyikan toggler bawaan navbar bawah di mobile */
          .main-header nav.navbar.navbar-expand-lg .navbar-toggler{
            display:none !important;
          }
        }

        /* ===================== FINAL SIDEBAR STYLE - TANPA TRANSISI PUTIH ===================== */

/* 1) Matikan SEMUA animasi/transisi pada collapse */
.sidebar .collapse,
.sidebar .collapsing,
.sidebar .nav-item,
.sidebar .nav-item a{
  transition: none !important;
  -webkit-transition: none !important;
  -moz-transition: none !important;
  -o-transition: none !important;
}

/* 2) HAPUS semua background default dari menu parent */
.sidebar .nav-primary > .nav-item > a,
.sidebar .nav-primary > .nav-item > a.collapsed,
.sidebar .nav-primary > .nav-item > a[aria-expanded="true"],
.sidebar .nav-primary > .nav-item > a[aria-expanded="false"],
.sidebar .nav-primary > .nav-item.active > a,
.sidebar .nav-primary > .nav-item.submenu > a,
.sidebar .nav-primary > .nav-item.submenu.active > a{
  background: none !important;
  background-color: transparent !important;
}

/* 3) Tetap teks putih untuk semua menu parent */
.sidebar .nav-primary .nav-item > a,
.sidebar .nav-primary .nav-item > a i,
.sidebar .nav-primary .nav-item > a p,
.sidebar .nav-primary .nav-item > a span,
.sidebar .nav-primary .nav-item > a .caret{
  color:#fff !important;
  opacity:1 !important;
}

/* 4) HANYA saat hover menu parent = background putih + teks hitam */
.sidebar .nav-primary > .nav-item > a:hover,
.sidebar .nav-primary > .nav-item > a:focus{
  background:#fff !important;
  background-color: #fff !important;
  border-radius: 8px !important;
}

.sidebar .nav-primary > .nav-item > a:hover,
.sidebar .nav-primary > .nav-item > a:hover i,
.sidebar .nav-primary > .nav-item > a:hover p,
.sidebar .nav-primary > .nav-item > a:hover span,
.sidebar .nav-primary > .nav-item > a:hover .caret,
.sidebar .nav-primary > .nav-item > a:focus,
.sidebar .nav-primary > .nav-item > a:focus i,
.sidebar .nav-primary > .nav-item > a:focus p{
  color:#111 !important;
}

/* 5) SUBMENU: background transparent, teks putih */
.sidebar .nav-collapse li a{
  background: transparent !important;
  color:#fff !important;
}

.sidebar .nav-collapse li a i,
.sidebar .nav-collapse li a span{
  color:#fff !important;
}

/* 6) SUBMENU: hover/active = background putih + teks hitam */
.sidebar .nav-collapse li a:hover,
.sidebar .nav-collapse li a:focus,
.sidebar .nav-collapse li.active > a{
  background:#fff !important;
  border-radius: 8px !important;
}

.sidebar .nav-collapse li a:hover,
.sidebar .nav-collapse li a:hover i,
.sidebar .nav-collapse li a:hover span,
.sidebar .nav-collapse li a:focus,
.sidebar .nav-collapse li a:focus i,
.sidebar .nav-collapse li a:focus span,
.sidebar .nav-collapse li.active > a,
.sidebar .nav-collapse li.active > a i,
.sidebar .nav-collapse li.active > a span{
  color:#111 !important;
}
    </style>

    <div class="wrapper">

        <!-- ===================== HEADER ===================== -->
        <div class="main-header">

            <!-- BAR ATAS: KIRI hamburger sidebar, KANAN hamburger akun -->
            <div class="navbar logo-header" style="background: linear-gradient(0deg, rgb(42, 44, 57) 0%, rgb(51, 54, 74) 100%);">

                <!-- hamburger SIDEBAR (ADMIN MENU) - HARUS TETAP KIRI -->
                <button class="navbar-toggler sidenav-toggler" type="button"
                        data-toggle="collapse" data-target="collapse"
                        aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon">
                        <i class="icon-menu"></i>
                    </span>
                </button>

                <!-- (nav-toggle tetap ada untuk desktop, tapi di mobile disembunyikan CSS) -->
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="icon-menu"></i>
                    </button>
                </div>

                <!-- hamburger KANAN (menu akun/topbar) -->
                <button class="topbar-toggler d-lg-none" type="button"
                        data-toggle="collapse" data-target="#navbarTop"
                        aria-controls="navbarTop" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>

            </div>

            <!-- NAVBAR BAWAH (DESKTOP) -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container-fluid">

                    <!-- Brand hanya desktop -->
                    <a class="navbar-brand d-none d-lg-block" href="#">
                        <?php echo htmlspecialchars($nama_desa); ?>
                    </a>

                    <button class="navbar-toggler" type="button"
                            data-toggle="collapse" data-target="#navbarTop"
                            aria-controls="navbarTop" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse justify-content-end" id="navbarTop">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item me-3">
                                <span class="nav-link text-white">
                                  Halo, <strong><?= htmlspecialchars($_SESSION['admin_nama']); ?></strong>
                                </span>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-user-circle"></i> Akun
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#gantiPassword">Ganti Password</a>
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#pengaturanAkun">Atur Akun</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="#" onclick="confirmLogout()">Keluar</a>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </nav>

        </div>
        <!-- =================== END HEADER =================== -->


        <div class="sidebar sidebar-style-2">
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <div class="sidebar-logo">
                        <a href="dashboard.php">
                            <img src="<?php echo $logo_path; ?>"
                                 alt="Logo <?php echo htmlspecialchars($nama_desa); ?>"
                                 class="sidebar-logo-img"
                                 onerror="this.src='../assets/img/logo-desa.png';">
                            <h5><?php echo htmlspecialchars($nama_desa); ?></h5>
                        </a>
                    </div>

                    <ul class="nav nav-primary">
                        <li class="nav-item">
                            <a href="dashboard.php" class="collapsed">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a data-toggle="collapse" href="#masterDataMenu" class="collapsed" aria-expanded="false">
                                <i class="fas fa-database"></i>
                                <p>Master Data</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="masterDataMenu">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="?page=pengguna">
                                            <i class="fas fa-user-secret"></i>
                                            <span class="sub-item">Pengguna</span>
                                        </a>
                                    </li>
                                    <li><a href="?page=strukturanggota"><i class="fas fa-users-cog"></i><span class="sub-item">Struktur Anggota</span></a></li>
                                    <li><a href="?page=pengaduan"><i class="fas fa-headset"></i><span class="sub-item">Pengaduan</span></a></li>
                                    <li><a href="?page=berita"><i class="fas fa-newspaper"></i><span class="sub-item">Berita</span></a></li>
                                    <li><a href="?page=galeri"><i class="fas fa-images"></i><span class="sub-item">Galeri</span></a></li>
                                    <li><a href="?page=komentar"><i class="fas fa-comments"></i><span class="sub-item">Komentar Berita</span></a></li>
                                    <li><a href="?page=belanja"><i class="fas fa-shopping-cart"></i><span class="sub-item">Belanja</span></a></li>
                                    <li><a href="?page=apbdesa"><i class="fas fa-money-bill"></i><span class="sub-item">APB Desa</span></a></li>
                                    <li><a href="?page=informasi_desa"><i class="fas fa-info-circle"></i><span class="sub-item">Informasi Desa</span></a></li>
                                    <li><a href="?page=banner"><i class="fas fa-image"></i><span class="sub-item">Banner Website</span></a></li>
                                    <li><a href="?page=footer"><i class="fas fa-shoe-prints"></i><span class="sub-item">Footer</span></a></li>
                                    <li><a href="?page=profil_desa"><i class="fas fa-info-circle"></i><span class="sub-item">Profil Desa</span></a></li>
                                    <li><a href="?page=listing_peta"><i class="fas fa-map-marked-alt mr-2"></i><span class="sub-item">Peta Desa</span></a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a data-toggle="collapse" href="#masterPendudukMenu" class="collapsed" aria-expanded="false">
                                <i class="fas fa-users"></i>
                                <p>Master Penduduk</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="masterPendudukMenu">
                                <ul class="nav nav-collapse">
                                    <li><a href="?page=pindah_datang"><i class="fas fa-exchange-alt"></i><span class="sub-item">Penduduk Pindah Datang</span></a></li>
                                    <li><a href="?page=mutasi_antar"><i class="fas fa-random"></i><span class="sub-item">Mutasi Antar</span></a></li>
                                    <li><a href="?page=dusun"><i class="fas fa-map-marker-alt"></i><span class="sub-item">Data Dusun</span></a></li>
                                    <li><a href="?page=infografis"><i class="fas fa-chart-bar"></i><span class="sub-item">Infografis</span></a></li>
                                    <li><a href="?page=umur"><i class="fas fa-chart-bar"></i><span class="sub-item">Rata-Rata Umur</span></a></li>
                                    <li><a href="?page=mata_pencaharian"><i class="fas fa-briefcase"></i><span class="sub-item">Mata Pencaharian</span></a></li>
                                    <li><a href="?page=pendidikan"><i class="fas fa-school"></i><span class="sub-item">Pendidikan</span></a></li>
                                    <li><a href="?page=etnis"><i class="fas fa-user-friends"></i><span class="sub-item">Suku/Etnis</span></a></li>
                                    <li><a href="?page=disabilitas"><i class="fas fa-wheelchair"></i><span class="sub-item">Disabilitas</span></a></li>
                                    <li><a href="?page=agama"><i class="fas fa-hands"></i><span class="sub-item">Data Agama</span></a></li>
                                    <li><a href="?page=lembaga_pendidikan"><i class="fas fa-book-open"></i><span class="sub-item">Lembaga Pendidikan</span></a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a data-toggle="collapse" href="#masterSuratMenu" class="collapsed" aria-expanded="false">
                                <i class="fas fa-envelope"></i>
                                <p>Master Surat</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="masterSuratMenu">
                                <ul class="nav nav-collapse">
                                    <li><a href="?page=sk-edaran"><i class="fas fa-envelope-open-text"></i><span class="sub-item">Surat Edaran</span></a></li>
                                    <li><a href="?page=sk-biasa"><i class="fas fa-file-alt"></i><span class="sub-item">SK Biasa</span></a></li>
                                    <li><a href="?page=surat-keterangan"><i class="fas fa-file-signature"></i><span class="sub-item">Surat Keterangan</span></a></li>
                                    <li><a href="?page=sk-kelahiran"><i class="fas fa-baby"></i><span class="sub-item">SK Kelahiran</span></a></li>
                                    <li><a href="?page=sk-kematian"><i class="fas fa-skull-crossbones"></i><span class="sub-item">SK Kematian</span></a></li>
                                    <li><a href="?page=buku-pemakaman"><i class="fas fa-file-alt"></i><span class="sub-item">Buku Pemakaman</span></a></li>
                                    <li><a href="?page=sk-ahliwaris"><i class="fas fa-user-friends"></i><span class="sub-item">SK Ahli Waris</span></a></li>
                                    <li><a href="?page=sk-izin"><i class="fas fa-id-card"></i><span class="sub-item">SK Izin</span></a></li>
                                    <li><a href="?page=surat-perintah-tugas"><i class="fas fa-tasks"></i><span class="sub-item">Surat Perintah Tugas</span></a></li>
                                    <li><a href="?page=sk-undangan"><i class="fas fa-calendar-check"></i><span class="sub-item">SK Undangan</span></a></li>
                                    <li><a href="?page=surat-notulen"><i class="fas fa-sticky-note"></i><span class="sub-item">Surat Notulen</span></a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item mt-3">
                            <a href="#" class="collapsed" data-toggle="modal" onclick="confirmLogout()">
                                <i class="fas fa-arrow-alt-circle-left"></i>
                                <p>Keluar</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="main-panel">
            <div class="content">
                <?php
                error_reporting(0);
                $page = @$_GET['page'];
                $act  = @$_GET['act'];

                switch ($page) {
                    case 'master':
                        if ($act == 'kelas') { include 'modul/master/kelas/data_kelas.php'; }
                        break;

                    case 'penduduk':
                        if ($act == '') { include 'modul/datapenduduk/data.php'; }
                        elseif ($act == 'import') { include 'modul/datapenduduk/import_data.php'; }
                        elseif ($act == 'del') { include 'modul/datapenduduk/del.php'; }
                        break;

                    case 'dusun':
                        if ($act == '') { include 'modul/dusun/data.php'; }
                        elseif ($act == 'del') { include 'modul/dusun/del.php'; }
                        break;

                    case 'mata_pencaharian':
                        if ($act == '') { include 'modul/mata_pencaharian/data.php'; }
                        elseif ($act == 'proses') { include 'modul/mata_pencaharian/export_excel.php'; }
                        break;

                    case 'pendidikan':
                        if ($act == '') { include 'modul/pendidikan/data.php'; }
                        elseif ($act == 'proses') { include 'modul/pendidikan/proses.php'; }
                        break;

                    case 'etnis':
                        if ($act == '') { include 'modul/etnis/data.php'; }
                        elseif ($act == 'proses') { include 'modul/etnis/proses.php'; }
                        break;

                    case 'disabilitas':
                        if ($act == '') { include 'modul/disabilitas/data.php'; }
                        elseif ($act == 'proses') { include 'modul/disabilitas/proses.php'; }
                        break;

                    case 'umur':
                        if ($act == '') { include 'modul/umur/data.php'; }
                        elseif ($act == 'proses') { include 'modul/umur/proses.php'; }
                        break;

                    case 'infografis':
                        if ($act == '') { include 'modul/infografis/data.php'; }
                        elseif ($act == 'proses') { include 'modul/infografis/proses.php'; }
                        break;

                    case 'pengguna':
                        if ($act == '') { include 'modul/pengguna/data.php'; }
                        elseif ($act == 'del') { include 'modul/pengguna/del.php'; }
                        break;

                    case 'strukturanggota':
                        if ($act == '') { include 'modul/strukturanggota/data.php'; }
                        elseif ($act == 'del') { include 'modul/strukturanggota/del.php'; }
                        break;

                    case 'galeri':
                        if ($act == '') { include 'modul/galeri/data.php'; }
                        elseif ($act == 'del') { include 'modul/galeri/del.php'; }
                        break;

                    case 'berita':
                        if ($act == '') { include 'modul/berita/data.php'; }
                        elseif ($act == 'del') { include 'modul/berita/del.php'; }
                        break;

                    case 'komentar':
                        if ($act == '') { include 'modul/komentar/data.php'; }
                        elseif ($act == 'del') { include 'modul/komentar/del.php'; }
                        break;

                    case 'belanja':
                        if ($act == '') { include 'modul/belanja/data.php'; }
                        elseif ($act == 'del') { include 'modul/belanja/del.php'; }
                        break;

                    case 'apbdesa':
                        if ($act == '') { include 'modul/apbdesa/data.php'; }
                        elseif ($act == 'import') { include 'modul/apbdesa/import_apdesa.php'; }
                        elseif ($act == 'del') { include 'modul/apbdesa/del.php'; }
                        break;

                    case 'informasi_desa':
                        if ($act == '') { include 'modul/informasi_desa/data.php'; }
                        elseif ($act == 'del') { include 'modul/informasi_desa/del.php'; }
                        break;

                    case 'banner':
                        if ($act == '') { include 'modul/banner/data.php'; }
                        elseif ($act == 'del') { include 'modul/banner/del.php'; }
                        break;

                    case 'footer':
                        if ($act == '') { include 'modul/footer/data.php'; }
                        elseif ($act == 'del') { include 'modul/footer/del.php'; }
                        break;

                    case 'profil_desa':
                        if ($act == '') { include 'modul/profil_desa/data.php'; }
                        elseif ($act == 'del') { include 'modul/profil_desa/del.php'; }
                        break;

                    case 'listing_peta':
                        if ($act == '') { include 'modul/listing_peta/data.php'; }
                        elseif ($act == 'del') { include 'modul/listing_peta/del.php'; }
                        break;

                    case 'lembaga_pendidikan':
                        if ($act == '') { include 'modul/lembaga_pendidikan/data.php'; }
                        elseif ($act == 'del') { include 'modul/lembaga_pendidikan/del.php'; }
                        break;

                    case 'pengajuan':
                        if ($act == '') { include 'modul/pengajuan/index.php'; }
                        elseif ($act == 'update') { include 'modul/pengajuan/update_status.php'; }
                        elseif ($act == 'del') { include 'modul/pengajuan/del.php'; }
                        break;

                    case 'sk-izin':
                        if ($act == '') { include 'modul/sk_izin/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_izin/proses.php'; }
                        break;

                    case 'sk-edaran':
                        if ($act == '') { include 'modul/sk_edaran/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_edaran/proses.php'; }
                        break;

                    case 'pengaduan':
                        if ($act == '') { include 'modul/pengaduan/data.php'; }
                        elseif ($act == 'del') { include 'modul/pengaduan/del.php'; }
                        break;

                    case 'sk-kelahiran':
                        if ($act == '') { include 'modul/sk_kelahiran/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_kelahiran/proses.php'; }
                        break;

                    case 'sk-kematian':
                        if ($act == '') { include 'modul/sk_kematian/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_kematian/proses.php'; }
                        break;

                    case 'buku-pemakaman':
                        if ($act == '') { include 'modul/buku_pemakaman/data.php'; }
                        elseif ($act == 'proses') { include 'modul/buku_pemakaman/proses.php'; }
                        break;

                    case 'sk-ahliwaris':
                        if ($act == '') { include 'modul/sk_ahliwaris/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_ahliwaris/proses.php'; }
                        break;

                    case 'sk-biasa':
                        if ($act == '') { include 'modul/sk_biasa/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_biasa/proses.php'; }
                        break;

                    case 'surat-keterangan':
                        if ($act == '') { include 'modul/surat_keterangan/data.php'; }
                        elseif ($act == 'proses') { include 'modul/surat_keterangan/proses.php'; }
                        break;

                    case 'surat-perintah-tugas':
                        if ($act == '') { include 'modul/surat_perintah_tugas/data.php'; }
                        elseif ($act == 'proses') { include 'modul/surat_perintah_tugas/proses.php'; }
                        break;

                    case 'sk-undangan':
                        if ($act == '') { include 'modul/sk_undangan/data.php'; }
                        elseif ($act == 'proses') { include 'modul/sk_undangan/proses.php'; }
                        break;

                    case 'surat-notulen':
                        if ($act == '') { include 'modul/surat_notulen/data.php'; }
                        elseif ($act == 'proses') { include 'modul/surat_notulen/proses.php'; }
                        break;

                    case 'pindah_datang':
                        if ($act == '') { include 'modul/pindah_datang/data.php'; }
                        break;

                    case 'mutasi':
                        if ($act == '') { include 'modul/mutasi/data.php'; }
                        break;

                    case 'mutasi_antar':
                        if ($act == '') { include 'modul/mutasi_antar/data.php'; }
                        elseif ($act == 'import') { include 'modul/mutasi_antar/import.php'; }
                        elseif ($act == 'del') { include 'modul/mutasi_antar/del.php'; }
                        break;

                    case 'agama':
                        if ($act == '') { include 'modul/agama/data.php'; }
                        elseif ($act == 'proses') { include 'modul/agama/proses.php'; }
                        break;

                    case '':
                        include 'modul/home.php';
                        break;

                    default:
                        echo "<b>Tidak ada Halaman</b>";
                        break;
                }
                ?>
            </div>
        </div>

        <!-- ========================================================================================================= -->
        <!-- ==========================================-(GANTI PASSWORD)-============================================= -->
        <!-- ========================================================================================================= -->
        <div class="modal fade bs-example-modal-sm" id="gantiPassword" tabindex="-1" role="dialog" aria-labelledby="gantiPass">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="gantiPass">Ganti Password</h4>
                    </div>
                    <form action="" method="post">
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="control-label">Password Lama</label>
                                <input name="pass" type="text" class="form-control" placeholder="Password Lama">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Password Baru</label>
                                <input name="pass1" type="text" class="form-control" placeholder="Password Baru">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button name="changePassword" type="submit" class="btn btn-primary">Ganti Password</button>
                        </div>
                    </form>
                    <?php
                    if (isset($_POST['changePassword'])) {
                        $passLama = $data['password'];
                        $pass = sha1($_POST['pass']);
                        $newPass = sha1($_POST['pass1']);

                        if ($passLama == $pass) {
                            mysqli_query($conn, "UPDATE tb_admin SET password='$newPass' WHERE id_admin='$data[id_admin]'");
                            echo "<script>alert('Password Telah berubah'); window.location.replace('dashboard.php');</script>";
                        } else {
                            echo "<script>alert('Password Lama Tidak cocok'); window.location.replace('dashboard.php');</script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="modal fade" id="pengaturanAkun" tabindex="-1" role="dialog" aria-labelledby="akunAtur">
            <div class="modal-dialog custom-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="akunAtur"><i class="fas fa-user-cog"></i> Pengaturan Akun</h3>
                    </div>
                    <form action="" method="post">
                        <div class="modal-body">
                            <div class="row mr-2 ml-2">
                                <div class="col-md-6 form-group mt-3">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_lengkap'] ?>">
                                    <input type="hidden" name="id" value="<?= $data['id_admin'] ?>">
                                </div>
                                <div class="col-md-6 form-group mt-3">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button name="updateProfile" type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['updateProfile'])) {
                        $sqlEdit = mysqli_query($conn, "UPDATE tb_admin SET nama_lengkap='$_POST[nama]', username='$_POST[username]' WHERE id_admin='$_POST[id]'") or die(mysqli_error($conn));
                        if ($sqlEdit) {
                            echo "<script>alert('Sukses! Data berhasil diperbarui'); window.location='dashboard.php';</script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- ========================================================================================================= -->
        <!-- ============================================-(FOOTER)-=================================================== -->
        <!-- ========================================================================================================= -->
        <footer class="footer">
            <div class="container">
                <div class="copyright ml-auto">
                    <!-- DIHAPUS: Desa Hibun Kantor Desa Hibun | 2024/2025 -->
                </div>
            </div>
        </footer>

    </div>
    </div>

<script src="../assets/js/core/jquery.3.2.1.min.js"></script>
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="../assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>
<script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="../assets/js/plugin/datatables/datatables.min.js"></script>
<script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>
<script src="../assets/js/atlantis.min.js"></script>
<script src="../assets/js/setting-demo.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<script>
$(document).ready(function() {

    // ====== INIT DATATABLES AMAN (tidak reinit) ======
    if ($('#basic-datatables').length && !$.fn.DataTable.isDataTable('#basic-datatables')) {
        $('#basic-datatables').DataTable({});
    }

    if ($('#multi-filter-select').length && !$.fn.DataTable.isDataTable('#multi-filter-select')) {
        $('#multi-filter-select').DataTable({
            "pageLength": 5,
            initComplete: function() {
                this.api().columns().every(function() {
                    var column = this;
                    var select = $('<select class="form-control"><option value=""></option></select>')
                        .appendTo($(column.footer()).empty())
                        .on('change', function() {
                            var val = $.fn.dataTable.util.escapeRegex($(this).val());
                            column.search(val ? '^' + val + '$' : '', true, false).draw();
                        });

                    column.data().unique().sort().each(function(d, j) {
                        select.append('<option value="' + d + '">' + d + '</option>')
                    });
                });
            }
        });
    }

    if ($('#add-row').length && !$.fn.DataTable.isDataTable('#add-row')) {
        $('#add-row').DataTable({ "pageLength": 5 });
    }

    var action = '<td> <div class="form-button-action"> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

    $('#addRowButton').click(function() {
        if ($('#add-row').length && $.fn.DataTable.isDataTable('#add-row')) {
            $('#add-row').DataTable().row.add([
                $("#addName").val(),
                $("#addPosition").val(),
                $("#addOffice").val(),
                action
            ]).draw(false);
        }
        $('#addRowModal').modal('hide');
    });

});
</script>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Anda akan keluar dari halaman ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Keluar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../login-desa/index.php';
        }
    });
}
</script>

</body>
</html>
