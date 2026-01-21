<?php
require '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil semua dusun
$dusun_q = mysqli_query($conn, "SELECT * FROM dusun ORDER BY id_dusun ASC");
$dusun_list = [];
foreach ($dusun_q as $d) {
    $dusun_list[] = $d;
}

// Ambil semua jenis pendidikan berdasarkan urutan id_pendidikan
$pendidikan = [];
$pendidikan_q = mysqli_query($conn, "SELECT DISTINCT jenis_pendidikan FROM pendidikan ORDER BY id_pendidikan ASC");
while ($row = mysqli_fetch_assoc($pendidikan_q)) {
    $pendidikan[] = $row['jenis_pendidikan'];
}

// Siapkan Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Pendidikan');

// Header kolom
$sheet->setCellValue('A1', 'Jenis Pendidikan');
$colIndex = 2; // Mulai dari kolom B
foreach ($dusun_list as $dusun) {
    $sheet->setCellValueByColumnAndRow($colIndex, 1, $dusun['nama_dusun']);
    $colIndex++;
}
$sheet->setCellValueByColumnAndRow($colIndex, 1, 'Jumlah');

// Data isi
$rowNum = 2;
foreach ($pendidikan as $jenis) {
    $sheet->setCellValue('A' . $rowNum, $jenis);

    $col = 2;
    $total_per_jenis = 0;

    foreach ($dusun_list as $dusun) {
        $jumlah = 0;
        $q = mysqli_query($conn, "SELECT jumlah FROM pendidikan WHERE jenis_pendidikan = '$jenis' AND id_dusun = '{$dusun['id_dusun']}'");
        if ($d = mysqli_fetch_assoc($q)) {
            $jumlah = $d['jumlah'];
        }

        $sheet->setCellValueByColumnAndRow($col, $rowNum, $jumlah);
        $total_per_jenis += $jumlah;
        $col++;
    }

    // Jumlah total horizontal per jenis pendidikan
    $sheet->setCellValueByColumnAndRow($col, $rowNum, $total_per_jenis);
    $rowNum++;
}

// Baris total akhir (bawah)
$sheet->setCellValue('A' . $rowNum, 'TOTAL');
$col = 2;
$grand_total = 0;

foreach ($dusun_list as $dusun) {
    $q = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM pendidikan WHERE id_dusun = '{$dusun['id_dusun']}'");
    $d = mysqli_fetch_assoc($q);
    $jumlah_total_dusun = $d['total'] ?? 0;
    $sheet->setCellValueByColumnAndRow($col, $rowNum, $jumlah_total_dusun);
    $grand_total += $jumlah_total_dusun;
    $col++;
}

// Jumlah total keseluruhan
$sheet->setCellValueByColumnAndRow($col, $rowNum, $grand_total);

// Format Times New Roman dan bold header + total
$sheet->getStyle("A1:" . $sheet->getHighestColumn() . $rowNum)
    ->getFont()->setName('Times New Roman');
$sheet->getStyle("A1:" . $sheet->getHighestColumn() . "1")->getFont()->setBold(true);
$sheet->getStyle("A$rowNum:" . $sheet->getHighestColumn() . $rowNum)->getFont()->setBold(true);

// Lebar otomatis
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$filename = 'Data_Pendidikan.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
