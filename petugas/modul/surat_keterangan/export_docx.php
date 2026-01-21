<?php
function formatTanggalIndo($tanggal) {
    return date('d F Y', strtotime($tanggal));
}

require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}
$id = intval($_GET['id']);

// Ambil data dari database
$q = mysqli_query($conn, "SELECT * FROM surat_keterangan WHERE id = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die('Data tidak ditemukan.');
}

$templatePath = __DIR__ . '/surat-keterangan.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

$tp->setValues([
    'nomor'             => $data['nomor'],
    'nama_kades'        => $data['nama_kades'],
    'nama'              => $data['nama'],
    'nik'               => $data['nik'],
    'tempat_lahir'      => $data['tempat_lahir'],
    'gender'            => $data['gender'],
    'agama'             => $data['agama'],
    'status'            => $data['status'],
    'pekerjaan'         => $data['pekerjaan'],
    'alamat'            => $data['alamat'],
    'keterangan'        => $data['keterangan'],
    'desa'              => $data['desa'],
    'kecamatan'         => $data['kecamatan'],
    'seorang'           => $data['seorang'],
    'pergunaan_surat'   => $data['pergunaan_surat'],
    'tanggal_surat'     => formatTanggalIndo($data['tanggal_surat'])
]);

$filename = 'Surat_Keterangan_' . $data['id'] . '.docx';
$outputPath = __DIR__ . '/' . $filename;
$tp->saveAs($outputPath);

header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Content-Length: ' . filesize($outputPath));
readfile($outputPath);
unlink($outputPath);
exit;
