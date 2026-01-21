<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['admin'])) {
?>
    <script>
        alert('Maaf ! Anda Belum Login !!');
        window.location = 'index.php';
    </script>
<?php
}
?>
<?php

$jumlahpengguna = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_admin"));
$jumlahberita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
$jumlahbarang = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM belanja"));
$id_login = @$_SESSION['admin'];

$sql = mysqli_query($conn, "SELECT * FROM tb_admin WHERE id_admin = '$id_login'") or die(mysqli_error($conn));
$data = mysqli_fetch_array($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kepala Desa | DESA Pancaroba</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" type="image/png" href="../assets/img/logo-desa.png" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

</head>
<script>
    WebFont.load({
        google: {
            "families": ["Lato:300,400,700,900"]
        },
        custom: {
            "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
            urls: ['../assets/css/fonts.min.css']
        },
        active: function() {
            sessionStorage.fonts = true;
        }
    });
</script>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/atlantis.min.css">
<link rel="stylesheet" href="../assets/css/demo.css">
</head>

<body>
    <div class="wrapper">
        <div class="main-header">
            <div class="navbar logo-header" style="background-color: #000276ff;">
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon">
                        <i class="icon-menu"></i>
                    </span>
                </button>
                <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="icon-menu"></i>
                    </button>
                </div>
            </div>
            <style>
                .rotate-icon {
                    animation: rotate 2s infinite linear;
                }

                @keyframes rotate {
                    from {
                        transform: rotate(0deg);
                    }

                    to {
                        transform: rotate(360deg);
                    }
                }

                .sidebar {
                    background-color: #000276ff;
                }

                .sidebar .nav-primary .nav-item a,
                .sidebar .nav-primary .nav-item a i {
                    color: #ffffff;
                }

                .sidebar .nav-primary .nav-item a,
                .sidebar .nav-primary .nav-item a i,
                .sidebar .nav-section .text-section,
                .sidebar .nav-section .sidebar-mini-icon,
                .sidebar .nav-section .sidebar-mini-icon i,
                .sidebar .nav-primary .nav-item .nav-link,
                .sidebar .nav-primary .nav-item .nav-link i,
                .sidebar .nav-primary .nav-item p {
                    color: #ffffff !important;
                }

                .sidebar .nav-primary .nav-item a span,
                .sidebar .nav-primary .nav-item a p {
                    color: #ffffff !important;
                }
            </style>

            <nav class="navbar navbar-header navbar-expand-lg">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                                <div class="avatar-sm">
                                    <i class="fas fa-cog settings-icon rotate-icon" style="font-size: 35px; color: black;" class="avatar-img rounded-circle"></i>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#gantiPassword" class="collapsed">Ganti Password</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#pengaturanAkun" class="collapsed">Atur akun</a>
                                        <div class="dropdown-divider"></div>
                                        <a href="#" class="dropdown-item" data-toggle="modal" onclick="confirmLogout()">Keluar</a>
                                    <li class="nav-item active mt-3"></li>
                        </li>
                </div>
                </ul>
                </li>
                </ul>
        </div>
        </nav>
    </div>

    <div class="sidebar sidebar-style-2">
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">

                <ul class="nav nav-primary">
                    <li class="nav-item">
                        <a href="dashboard.php" class="collapsed">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Master Data</h4>
                    </li>
                    <li class="nav-item">
                        <a href="?page=penduduk">
                            <i class="fas fa-users"></i>
                            <p>Data Penduduk</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Master Surat</h4>
                    </li>
                    <li class="nav-item">
                        <a href="?page=suratmasuk">
                            <i class="fas fa-envelope-open"></i>
                            <p>Surat Masuk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=suratkeluar">
                            <i class="fas fa-paper-plane"></i>
                            <p>Surat Keluar</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Master Laporan</h4>
                    </li>
                    <li class="nav-item">
                        <a href="?page=laporansm">
                            <i class="far fa-file-archive"></i>
                            <p>Laporan Surat Masuk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=laporansk">
                            <i class="far fa-file-archive"></i>
                            <p>Laporan Surat Keluar</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=laporanpn">
                            <i class="fas fa-file-signature"></i>
                            <p>Laporan Pengajuan</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Galery Surat</h4>
                    </li>
                    <li class="nav-item">
                        <a href="?page=galerymasuk">
                            <i class="fas fa-images"></i>
                            <p>Galery Masuk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=galerykeluar">
                            <i class="fas fa-images"></i>
                            <p>Galery Keluar</p>
                        </a>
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
            error_reporting();
            $page = @$_GET['page'];
            $act = @$_GET['act'];

            if ($page == 'data') {
                if ($act == 'data') {
                    include 'modul/data/data/data_data.php';
                } 
            } elseif ($page == 'penduduk') {
                if ($act == '') {
                    include 'modul/datapenduduk/data.php';
                } elseif ($act == 'import') {
                    include 'modul/datapenduduk/import_data.php';
                } elseif ($act == 'del') {
                    include 'modul/datapenduduk/del.php';
                }
            } elseif ($page == 'suratmasuk') {
                if ($act == '') {
                    include 'modul/suratmasuk/data.php';
                } elseif ($act == 'ubah') {
                    include 'modul/suratmasuk/proses.php';
                } elseif ($act == 'liat') {
                    include 'modul/suratmasuk/review.php';
                }
            } elseif ($page == 'suratkeluar') {
                if ($act == '') {
                    include 'modul/suratkeluar/data.php';
                } elseif ($act == 'proses') {
                    include 'modul/suratkeluar/proses.php';
                }
            } elseif ($page == 'pengguna') {
                if ($act == '') {
                    include 'modul/pengguna/data.php';
                } elseif ($act == 'del') {
                    include 'modal/waktu/del.php';
                }
            } elseif ($page == 'laporansm') {
                if ($act == '') {
                    include 'modul/laporansm/data.php';
                } 
            } elseif ($page == 'galerymasuk') {
                if ($act == '') {
                    include 'modul/galerymasuk/data.php';
                } 
            } elseif ($page == 'galerykeluar') {
                if ($act == '') {
                    include 'modul/galerykeluar/data.php';
                } 
            } elseif ($page == 'laporansk') {
                if ($act == '') {
                    include 'modul/laporansk/data.php';
                } 
            } elseif ($page == 'backup') {
                if ($act == '') {
                    include 'modul/backup/data.php';
                }
            } elseif ($page == 'laporanpn') {
                if ($act == '') {
                    include 'modul/laporanpn/data.php';
                }
            } elseif ($page == 'laporan') {
                if ($page == 'laporan') {
                    if ($act == '') {
                        include 'modul/laporan/laporan.php';
                    }
                } elseif ($page == '') {
                    include 'modul/home.php';
                } else {
                    echo "<b>Tidak ada Halaman</b>";
                }
            } elseif ($page == '') {
                include 'modul/home.php';
            } else {
                echo "<b>Tidak ada Halaman</b>";
            }
            ?>
        </div>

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
                            <button name="changePassword" type="submit" class="btn btn-primary">Ganti
                                Password</button>
                        </div>
                    </form>
                    <?php
                    if (isset($_POST['changePassword'])) {
                        $passLama = $data['password'];
                        $pass = sha1($_POST['pass']);
                        $newPass = sha1($_POST['pass1']);

                        if ($passLama == $pass) {
                            $set = mysqli_query($con, "UPDATE tb_admin SET password='$newPass' WHERE id_admin='$data[id_admin]' ");
                            echo "<script type='text/javascript'>
				alert('Password Telah berubah')
				window.location.replace('dashboard.php'); 
				</script>";
                        } else {
                            echo "<script type='text/javascript'>
				alert('Password Lama Tidak cocok')
				window.location.replace('dashboard.php'); 
				</script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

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

        <div class="modal fade" id="pengaturanAkun" tabindex="-1" role="dialog" aria-labelledby="akunAtur">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="akunAtur"><i class="fas fa-user-cog"></i> Pengaturan Akun</h3>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="form-group" style="text-align: center;">
                                <div style="position: relative; display: inline-block;">
                                    <p>
                                        <img src="../assets/img/user/<?= $data['foto'] ?>" style="height: 100px; width: 100px; border-radius: 50%;" id="profile-image">
                                    </p>
                                    <label for="upload" style="cursor: pointer; color: blue; text-decoration: underline; display: block; margin: 10px auto;">Edit Foto</label>
                                    <input type="file" name="foto" id="upload" style="display: none;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= $data['nama_lengkap'] ?>">
                                <input type="hidden" name="id" value="<?= $data['id_admin'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button name="updateProfile" type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                    <?php
                    if (isset($_POST['updateProfile'])) {

                        $gambar = @$_FILES['foto']['name'];
                        if (!empty($gambar)) {
                            move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/img/user/$gambar");
                            $ganti = mysqli_query($con, "UPDATE tb_admin SET foto='$gambar' WHERE id_admin='$_POST[id]' ");
                        }

                        $sqlEdit = mysqli_query($con, "UPDATE tb_admin SET nama_lengkap='$_POST[nama]',username='$_POST[username]' WHERE id_admin='$_POST[id]' ") or die(mysqli_error($konek));

                        if ($sqlEdit) {
                            echo "<script>
                        alert('Sukses ! Data berhasil diperbarui');
                        window.location='dashboard.php';
                        </script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <footer class="footer">
            <div class="container">
                <div class="copyright ml-auto">
                    Desa Pancaroba<a href="index.php">Mahasiswa UBSI </a> | 2025/2026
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
    <script>
        $(document).ready(function() {
            $('#basic-datatables').DataTable({});

            $('#multi-filter-select').DataTable({
                "pageLength": 5,
                initComplete: function() {
                    this.api().columns().every(function() {
                        var column = this;
                        var select = $('<select class="form-control"><option value=""></option></select>')
                            .appendTo($(column.footer()).empty())
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>')
                        });
                    });
                }
            });

            $('#add-row').DataTable({
                "pageLength": 5,
            });

            var action = '<td> <div class="form-button-action"> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

            $('#addRowButton').click(function() {
                $('#add-row').dataTable().fnAddData([
                    $("#addName").val(),
                    $("#addPosition").val(),
                    $("#addOffice").val(),
                    action
                ]);
                $('#addRowModal').modal('hide');

            });
        });
    </script>
</body>

</html>