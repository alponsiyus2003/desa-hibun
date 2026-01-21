<?php
session_start();
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Register | Arsip-Desa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/logo-desa.png" />
    <link rel="stylesheet" href="../assets/_login/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/_login/css/main.css">
    <link rel="stylesheet" href="../assets/js/plugin/sweetalert/sweetalert.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body {
            background: linear-gradient(0deg, rgb(42, 44, 57) 0%, rgb(51, 54, 74) 100%);
            background-attachment: fixed;
        }

        .register-box {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 50px 40px;
            max-width: 500px;
            margin: auto;
            margin-top: 80px;
        }

        .btn-register {
            background: #34375DFF;
            color: #fff;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .btn-register:hover {
            background: #C5C7EFFF;
            color: #fff;
        }
        .register-box {
            background: #fff;
            border-radius: 16px;
            padding: 40px 30px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .register-box img {
            width: 80px;
            display: block;
            margin: 0 auto 20px;
        }

        .register-box h2 {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
    </style>
</head>

<body>

    <div class="register-box">
        <div class="text-center mb-4">
            <img src="../assets/img/logo-desa.png" width="80">
            <h2 class="mt-2">SIGN IN</h2>
        </div>

        <form method="post">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jeniskelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password (min. 6 karakter)</label>
                <input type="password" name="password" id="password" class="form-control" required minlength="6">
            </div>

            <!-- Tambahan reCAPTCHA -->
            <div class="g-recaptcha my-3" data-sitekey="6LdOrXwrAAAAADU-Tp3dBA61g3jPisKheGt6JEsl"></div>

            <button type="submit" name="register" class="btn btn-register btn-block">Daftar</button>
            <div class="text-center mt-3">
                <a href="index.php">Sudah punya akun? Login</a>
            </div>
        </form>

        <?php
        if (isset($_POST['register'])) {
            $nama = mysqli_real_escape_string($conn, $_POST['nama']);
            $jk = mysqli_real_escape_string($conn, $_POST['jeniskelamin']);
            $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $password = sha1($_POST['password']);

            // Validasi reCAPTCHA
            $recaptchaResponse = $_POST['g-recaptcha-response'];
            $secretKey = "6LdOrXwrAAAAALcz0sZBPh2kMtMghcUpUAxhKWqy";
            $remoteIp = $_SERVER['REMOTE_ADDR'];
            $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse&remoteip=$remoteIp");
            $responseKeys = json_decode($verify, true);

            if (!$responseKeys["success"]) {
                echo "<script>
                    setTimeout(function() {
                        swal('Verifikasi Gagal!', 'Silakan centang reCAPTCHA terlebih dahulu.', 'error');
                    }, 100);
                </script>";
                exit;
            }

            // Cek apakah username sudah digunakan
            $cek = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username='$username'");
            if (mysqli_num_rows($cek) > 0) {
                echo "<script>
                    setTimeout(function() {
                        swal('Gagal!', 'Username sudah digunakan.', 'error');
                    }, 100);
                </script>";
            } else {
                // Simpan ke database
                $insert = mysqli_query($conn, "INSERT INTO tb_admin 
                (nama_lengkap, jenis_kelamin, jabatan, username, password, aktif) 
                VALUES 
                ('$nama', '$jk', '$jabatan', '$username', '$password', 'Y')");

                if ($insert) {
                    echo "<script>
                        setTimeout(function() {
                            swal('Berhasil!', 'Akun berhasil dibuat.', 'success');
                        }, 100);
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 3000);
                    </script>";
                } else {
                    echo "<script>
                        setTimeout(function() {
                            swal('Gagal!', 'Terjadi kesalahan saat menyimpan data.', 'error');
                        }, 100);
                    </script>";
                }
            }
        }
        ?>
    </div>

    <script src="../assets/_login/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="../assets/_login/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>
</body>
</html>
