<?php
require '../vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../config/db.php';

// Ambil data dari database
$sql = "SELECT * FROM apbdesa";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set judul kolom (header Excel)
$headers = ['ID', 'Pendapatan 2025', 'Pembiayaan / SILPA', 'Total Pendapatan', 'Dana Desa', 'Alokasi Dana Desa', 'BHPRD', 'Total Belanja'];
$sheet->fromArray($headers, NULL, 'A1');

// Isi data ke baris selanjutnya
$rowIndex = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowIndex, $row['id']);
    $sheet->setCellValue('B' . $rowIndex, $row['pendapatan']);
    $sheet->setCellValue('C' . $rowIndex, $row['pembiayaan_silpa']);
    $sheet->setCellValue('D' . $rowIndex, $row['total_pendapatan']);
    $sheet->setCellValue('E' . $rowIndex, $row['dana_desa']);
    $sheet->setCellValue('F' . $rowIndex, $row['alokasi_dana_desa']);
    $sheet->setCellValue('G' . $rowIndex, $row['bhprd']);
    $sheet->setCellValue('H' . $rowIndex, $row['total_belanja']);
    $rowIndex++;
}

// Buat file Excel
$writer = new Xlsx($spreadsheet);

// Atur header untuk download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="apbdesa_export.xlsx"');
header('Cache-Control: max-age=0');

// Simpan ke output (download)
$writer->save('php://output');
exit;
