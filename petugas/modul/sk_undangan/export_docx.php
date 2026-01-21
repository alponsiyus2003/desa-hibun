<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Validasi ID
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM sk_undangan WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

// Cek template
$templatePath = __DIR__ . '/sk-undangan.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan di: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// Proses tembusan jadi list a., b., c., ...
$tembusanList = explode("\n", trim($data['tembusan']));
$tembusanFormatted = '';
$alphabet = range('a', 'z');

foreach ($tembusanList as $i => $baris) {
    if (trim($baris) !== '') {
        $prefix = isset($alphabet[$i]) ? $alphabet[$i] : '(' . ($i + 1) . ')';
        $tembusanFormatted .= $prefix . '. ' . trim($baris) . "\n";
    }
}

// Set nilai ke template
$tp->setValues([
    'nomor'              => $data['nomor'],
    'kepada'             => $data['kepada'],
    'sifat'              => $data['sifat'],
    'lampiran'           => $data['lampiran'],
    'hari'               => $data['hari'],
    'tanggal'            => date('d-m-Y', strtotime($data['tanggal'])),
    'waktu_acara'        => $data['waktu_acara'],
    'tempat_acara'       => $data['tempat_acara'],
    'nama_acara'         => $data['nama_acara'],
    'isi_penutup_surat'  => $data['isi_penutup_surat'],
    'nama_kades'         => $data['nama_kades'],
    'tanggal_surat'      => date('d-m-Y', strtotime($data['tanggal_surat'])),
    'tembusan'           => $tembusanFormatted
]);

// Simpan file hasil
$filename = 'Surat_Undangan_' . $data['id'] . '.docx';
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
