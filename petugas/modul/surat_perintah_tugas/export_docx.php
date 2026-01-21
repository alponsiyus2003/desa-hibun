<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan.'); window.history.back();</script>";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM surat_perintah_tugas WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan.'); window.history.back();</script>";
    exit;
}

// Buat isi daftar nama + jabatan berformat bernomor
$nama_list = explode(',', $data['nama']); // misal: "Ester,Sumanto"
$jabatan_list = explode(',', $data['jabatan']);

$anggota_formatted = "";
foreach ($nama_list as $i => $nama) {
    $jabatan = isset($jabatan_list[$i]) ? $jabatan_list[$i] : '-';
    $anggota_formatted .= ($i + 1) . ". Nama: $nama\n   Jabatan: $jabatan\n\n";
}

$templatePath = __DIR__ . '/surat-perintah-tugas.docx';
$template = new TemplateProcessor($templatePath);

$template->setValues([
    'nomor'          => $data['nomor'],
    'dasar_surat'    => $data['dasar_surat'],
    'nama'           => trim($anggota_formatted),
    'surat_untuk'    => $data['surat_untuk'],
    'tanggal_surat'  => date('d F Y', strtotime($data['tanggal_surat'])),
    'nama_kades'     => $data['nama_kades']
]);

$filename = 'Surat_Perintah_Tugas_' . $data['id'] . '.docx';
$template->saveAs($filename);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
readfile($filename);
unlink($filename);
exit;
