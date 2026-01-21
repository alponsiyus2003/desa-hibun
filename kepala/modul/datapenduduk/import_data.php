<?php
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\IOFactory;

include '../config/db.php'; 

if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] == 0) {
    $fileName = $_FILES['excelFile']['tmp_name'];
    
    $spreadsheet = IOFactory::load($fileName);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray();

    array_shift($data);

    $conn->begin_transaction();

    try {
        foreach ($data as $row) {
            $nik = $row[0];
            $nama = $row[1];
            $tempat_lahir = $row[2];
            $tanggal_lahir = $row[3];
            $jenis_kelamin = $row[4];
            $agama = $row[5];

            $sql = "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssssss', $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama);
            $stmt->execute();
        }

        $conn->commit();
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data berhasil diimpor!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = '?page=penduduk';
                    }
                });
              </script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Data gagal diimpor: " . $e->getMessage() . "',
                });
              </script>";
    }
} else {
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'File tidak valid atau tidak ada.',
            });
          </script>";
}

$conn->close();
