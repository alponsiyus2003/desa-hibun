<?php
require '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Ambil semua data dusun
$dusun_q = mysqli_query($conn, "SELECT * FROM dusun ORDER BY id_dusun ASC");
$dusun_list = [];
foreach ($dusun_q as $d) {
    $dusun_list[] = ['id_dusun' => $d['id_dusun'], 'nama' => $d['nama_dusun']];
}

// Ambil semua jenis cacat unik
$cacat_q = mysqli_query($conn, "SELECT DISTINCT sakit_cacat FROM cacat ORDER BY sakit_cacat ASC");
$cacat_list = [];
while ($row = mysqli_fetch_assoc($cacat_q)) {
    $cacat_list[] = $row['sakit_cacat'];
}

// Siapkan Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Cacat');

// Header baris pertama
$sheet->setCellValue('A1', 'Jenis Cacat');
$colIndex = 2;
$kolom_dusun_gender = [];

foreach ($dusun_list as $dusun) {
    foreach (['L', 'P'] as $jk) {
        $label = $dusun['nama'] . " ($jk)";
        $sheet->setCellValueByColumnAndRow($colIndex, 1, $label);
        $kolom_dusun_gender[] = ['id_dusun' => $dusun['id_dusun'], 'gender' => $jk];
        $colIndex++;
    }
}
$sheet->setCellValueByColumnAndRow($colIndex, 1, 'Jumlah');

// Isi data
$rowNum = 2;
foreach ($cacat_list as $cacat) {
    $sheet->setCellValue('A' . $rowNum, $cacat);

    $col = 2;
    $total = 0;

    foreach ($kolom_dusun_gender as $item) {
        $id_dusun = $item['id_dusun'];
        $gender = $item['gender'];

        $q = mysqli_query($conn, "SELECT jumlah FROM cacat WHERE sakit_cacat = '$cacat' AND id_dusun = '$id_dusun' AND gender = '$gender'");
        $jumlah = 0;
        if ($d = mysqli_fetch_assoc($q)) {
            $jumlah = $d['jumlah'];
        }

        $sheet->setCellValueByColumnAndRow($col, $rowNum, $jumlah);
        $total += $jumlah;
        $col++;
    }

    $sheet->setCellValueByColumnAndRow($col, $rowNum, $total);
    $rowNum++;
}

// Baris total bawah
$sheet->setCellValue('A' . $rowNum, 'TOTAL');
$col = 2;
$max_col = count($kolom_dusun_gender);

for ($i = 0; $i < $max_col; $i++) {
    $col_letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 2);
    $range = $col_letter . '2:' . $col_letter . ($rowNum - 1);
    $sheet->setCellValue($col_letter . $rowNum, "=SUM($range)");
}
$last_col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($max_col + 2);
$sheet->setCellValue($last_col . $rowNum, "=SUM(" . $last_col . "2:" . $last_col . ($rowNum - 1) . ")");

// Formatting: Bold, font Times New Roman, dan rata tengah
$highestColumn = $sheet->getHighestColumn();
$sheet->getStyle("A1:{$highestColumn}1")->getFont()->setBold(true);
$sheet->getStyle("A{$rowNum}:{$highestColumn}{$rowNum}")->getFont()->setBold(true);
$sheet->getStyle("A1:{$highestColumn}{$rowNum}")->getFont()->setName('Times New Roman');
$sheet->getStyle("A1:{$highestColumn}{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("A1:{$highestColumn}{$rowNum}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

// Lebar kolom otomatis
foreach (range('A', $highestColumn) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$filename = 'Data_Cacat.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
