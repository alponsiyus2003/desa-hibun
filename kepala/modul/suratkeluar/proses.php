<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_skr = $_POST['id_skr'];
    
    if (isset($_POST['action']) && $_POST['action'] === 'approve') {
        $query = "UPDATE suratkeluar SET status='Disetujui' WHERE id_skr='$id_skr'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "<script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Status berhasil diubah menjadi Disetujui',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '?page=suratkeluar';
                }
            });
            </script>";
        } else {
            echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Status gagal diubah',
                icon: 'error',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '?page=suratkeluar';
                }
            });
            </script>";
        }
    }

    if (isset($_POST['message']) && !empty($_POST['message'])) {
        $message = $_POST['message'];
        $query = "UPDATE suratkeluar SET status='Tidak Disetujui', pesan='$message' WHERE id_skr='$id_skr'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "<script>
            Swal.fire({
                title: 'Pesan Terkirim!',
                text: 'Status berhasil diubah menjadi Tidak Disetujui',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '?page=suratkeluar';
                }
            });
            </script>";
        } else {
            echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Pesan gagal dikirim',
                icon: 'error',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '?page=suratkeluar';
                }
            });
            </script>";
        }
    }
}
