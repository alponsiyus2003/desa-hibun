<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Validasi ID
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM sk_edaran WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

// Cek file template
$templatePath = __DIR__ . '/sk-edaran.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan di: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// Isi data ke template
$tp->setValues([
    'tanggal_edaran'  => date('d-m-Y', strtotime($data['tanggal_edaran'])),
    'kepada'          => $data['kepada'],
    'nomor'           => $data['nomor'],
    'tentang_surat'   => $data['tentang_surat'],
    'isi_surat'       => $data['isi_surat'],
    'nama_kades'      => $data['nama_kades']
]);

// Simpan file sementara
$filename = 'Surat_Edaran_' . $data['id'] . '.docx';
$output = __DIR__ . '/' . $filename;
$tp->saveAs($output);

// Kirim file ke browser
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($output));
readfile($output);

// Hapus file sementara setelah diunduh
unlink($output);
exit;
