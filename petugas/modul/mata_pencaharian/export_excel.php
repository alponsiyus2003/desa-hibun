<?php
require '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;

// Ambil semua dusun
$dusun_q = mysqli_query($conn, "SELECT * FROM dusun ORDER BY id_dusun ASC");
$dusun_list = [];
foreach ($dusun_q as $d) {
    $dusun_list[] = $d;
}

// Ambil semua jenis pekerjaan berdasarkan urutan id_pekerjaan
$jobs = [];
$job_q = mysqli_query($conn, "SELECT * FROM mata_pencaharian ORDER BY id_pekerjaan ASC");
while ($row = mysqli_fetch_assoc($job_q)) {
    $jenis = $row['jenis_pekerjaan'];
    if (!in_array($jenis, $jobs)) {
        $jobs[] = $jenis;
    }
}

// Siapkan Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Mata Pencaharian');

// Header kolom
$sheet->setCellValue('A1', 'Jenis Pekerjaan');
$colIndex = 2; // Mulai dari kolom B
foreach ($dusun_list as $dusun) {
    $sheet->setCellValueByColumnAndRow($colIndex, 1, $dusun['nama_dusun']);
    $colIndex++;
}
$sheet->setCellValueByColumnAndRow($colIndex, 1, 'Jumlah');

// Data isi
$rowNum = 2;
foreach ($jobs as $jenis) {
    $sheet->setCellValue('A' . $rowNum, $jenis);

    $col = 2;
    $total_per_pekerjaan = 0;

    foreach ($dusun_list as $dusun) {
        $jumlah = 0;
        $q = mysqli_query($conn, "SELECT jumlah FROM mata_pencaharian WHERE jenis_pekerjaan = '$jenis' AND id_dusun = '{$dusun['id_dusun']}'");
        if ($d = mysqli_fetch_assoc($q)) {
            $jumlah = $d['jumlah'];
        }

        $sheet->setCellValueByColumnAndRow($col, $rowNum, $jumlah);
        $total_per_pekerjaan += $jumlah;
        $col++;
    }

    $sheet->setCellValueByColumnAndRow($col, $rowNum, $total_per_pekerjaan);
    $rowNum++;
}

// Baris total akhir (bawah)
$sheet->setCellValue('A' . $rowNum, 'TOTAL');
$col = 2;
$grand_total = 0;

foreach ($dusun_list as $dusun) {
    $q = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM mata_pencaharian WHERE id_dusun = '{$dusun['id_dusun']}'");
    $d = mysqli_fetch_assoc($q);
    $sheet->setCellValueByColumnAndRow($col, $rowNum, $d['total']);
    $grand_total += $d['total'];
    $col++;
}
$sheet->setCellValueByColumnAndRow($col, $rowNum, $grand_total);

// Format font Times New Roman
$sheet->getStyle("A1:" . $sheet->getHighestColumn() . $rowNum)
    ->getFont()->setName('Times New Roman');

// Bold untuk header & total
$sheet->getStyle("A1:" . $sheet->getHighestColumn() . "1")->getFont()->setBold(true);
$sheet->getStyle("A$rowNum:" . $sheet->getHighestColumn() . $rowNum)->getFont()->setBold(true);

// Otomatis lebar kolom
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$filename = 'Data_Mata_Pencaharian.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
