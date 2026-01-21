<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Validasi ID dari URL
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM sk_notulen WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

// Cek file template DOCX
$templatePath = __DIR__ . '/surat_notulen.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan di: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// Format acara menjadi list bernomor
$acaraList = explode("\n", trim($data['acara']));
$acaraFormatted = "Acara:\n";
foreach ($acaraList as $i => $baris) {
    if (trim($baris) !== '') {
        $acaraFormatted .= ($i + 1) . '. ' . trim($baris) . "\n";
    }
}

// Format peserta menjadi list bernomor
$pesertaList = explode("\n", trim($data['peserta']));
$pesertaFormatted = "Peserta:\n";
foreach ($pesertaList as $i => $baris) {
    if (trim($baris) !== '') {
        $pesertaFormatted .= ($i + 1) . '. ' . trim($baris) . "\n";
    }
}

// Set nilai ke template
$tp->setValues([
    'sidang/rapat'     => $data['jenis_rapat'],
    'hari'             => $data['hari'],
    'tanggal'          => date('d-m-Y', strtotime($data['tanggal'])),
    'acara'            => $acaraFormatted,
    'nama_ketua'       => $data['nama_ketua'],
    'nama_sekretaris'  => $data['nama_sekretaris'],
    'pencatat'         => $data['pencatat'],
    'peserta'          => $pesertaFormatted,
    'pembahasan'       => $data['pembahasan'],
    'kesimpulan'       => $data['kesimpulan'],
    'nama_penjabat'    => $data['nama_penjabat']
]);

// Simpan file hasil sementara
$filename = 'Notulen_Rapat_' . $data['id'] . '.docx';
$output = __DIR__ . '/' . $filename;
$tp->saveAs($output);

// Kirim file ke browser untuk diunduh
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($output));
readfile($output);

// Hapus file setelah diunduh
unlink($output);
exit;
