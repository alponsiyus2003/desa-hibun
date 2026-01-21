<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Silahkan Login</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" type="image/png" href="assets/img/logo-desa.png"/>
    <link rel="stylesheet" type="text/css" href="../assets/_login/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/fonts/iconic/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/vendor/animate/animate.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/vendor/css-hamburgers/hamburgers.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/vendor/animsition/css/animsition.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/vendor/select2/select2.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/vendor/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/css/util.css">
	<link rel="stylesheet" type="text/css" href="../assets/_login/css/main.css">

    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Lato:300,400,700,900"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                    "simple-line-icons"
                ],
                urls: ['assets/css/fonts.min.css']
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/atlantis.min.css">
    <link rel="stylesheet" href="assets/css/demo.css">
</head>

<body>

    <div class="wrapper overlay-sidebar bg-warning">
        <div class="main-header" style="background-color: #1269DB;">
            <div class="container">
                <div class="logo-header" data-background-color="blue2">
                    <a href="index.php">
                        <img src="assets/img/logo-desa.png" alt="navbar brand" class="navbar-brand" width="40">
                        <b class="text-white">Desa Pancaroba</b>
                    </a>
                </div>
            </div>
        </div>
        <div class="main-panel">
            <div class="content">
                <div class="panel-header bg-primary-gradient">
                    <div class="container">
                        <div class="page-inner py-5">
                            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                                <div>
                                    <h2 class="text-white pb-2 fw-bold">DESA Pancaroba</h2>
                                    <h5 class="text-white op-7 mb-2">Aplikasi Pengarsipan Surat</h5>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-inner mt--5">
                    <div class="row">
                        <!-- Row -->
                        <div class="col-md-4 ml-auto mr-auto col-sm-12 col-xs-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                        <h4 class="card-title"><b>MAAF ANDA BELUM LOGIN</b></h4>
                                    </center>
                                </div>
                                <div class="card-body">
                                    <ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center"
                                        id="pills-tab-with-icon" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link" href="index.php">
                                                <i class="flaticon-profile-1"></i>
                                                Silakan Login
                                            </a>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div> <!-- end row-->
                </div>
                <div class="col-md-5 ml-auto mr-auto col-sm-14 col-xs-14">
                    <center>
                    <svg class="pl" width="230" height="230" viewBox="0 0 240 240">
                        <circle class="pl__ring pl__ring--a" cx="120" cy="120" r="105" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 660" stroke-dashoffset="-330" stroke-linecap="round"></circle>
                        <circle class="pl__ring pl__ring--b" cx="120" cy="120" r="35" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 220" stroke-dashoffset="-110" stroke-linecap="round"></circle>
                        <circle class="pl__ring pl__ring--c" cx="85" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                        <circle class="pl__ring pl__ring--d" cx="155" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                    </svg>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <!-- <footer class="footer">
        <div class="container">
            <div class="copyright ml-auto">
                &copy;
                <?php echo date('Y'); ?> SDN 11 Sangku (<a href="index.php">Desto Tabaru </a>| 2023)
            </div>
        </div>
    </footer> -->
    <script src="assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
    <script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>
    <script src="assets/js/atlantis.min.js"></script>
</body>
</html>