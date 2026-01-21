<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Validasi ID
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM surat_izin WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

// Pastikan template ada
$templatePath = __DIR__ . '/sk-izin.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan di: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// Isi data ke template
$tp->setValues([
    'nomor'         => $data['nomor_surat'],
    'surat_tentang' => $data['surat_tentang'],
    'dasar_surat'   => $data['dasar_surat'],
    'nama'          => $data['nama'],
    'jabatan'       => $data['jabatan'],
    'alamat'        => $data['alamat'],
    'surat_untuk'   => $data['surat_untuk'],
    'tgl_surat'     => date('d-m-Y', strtotime($data['tgl_surat'])),
    'nama_kades'    => $data['nama_kades']
]);

$filename = 'Surat_Izin_' . $data['id'] . '.docx';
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
unlink($output);
exit;
