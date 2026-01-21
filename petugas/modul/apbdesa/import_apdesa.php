<?php
require '../vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\IOFactory;

include '../config/db.php';

if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] == 0) {
    $fileName = $_FILES['excelFile']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($fileName);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray(null, true, true, true); // menggunakan key huruf kolom A, B, C, dst.

        echo "<div class='container mt-4'>";
        echo "<h4>📊 Data Ditemukan dalam File Excel:</h4>";
        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered table-striped'>";
        
        $isFirstRow = true;
        foreach ($data as $row) {
            if ($isFirstRow) {
                echo "<thead><tr>";
                foreach ($row as $header) {
                    echo "<th>" . htmlspecialchars($header) . "</th>";
                }
                echo "</tr></thead><tbody>";
                $isFirstRow = false;
            } else {
                echo "<tr>";
                foreach ($row as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
                echo "</tr>";
            }
        }
        echo "</tbody></table></div></div>";

    } catch (Exception $e) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal membaca file',
                text: '" . $e->getMessage() . "',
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
?>
