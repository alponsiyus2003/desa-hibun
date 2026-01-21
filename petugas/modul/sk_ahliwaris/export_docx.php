<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}
$id = intval($_GET['id']);

// data utama
$q = mysqli_query($conn, "SELECT * FROM sk_ahliwaris WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

// gabungkan detail ahli waris
$list = mysqli_query($conn, "SELECT * FROM sk_ahliwaris_detail WHERE id_surat='$id'");
$daftar = '';
$no = 1;
while ($d = mysqli_fetch_assoc($list)) {
    $daftar .= $no.". Nama: ".$d['nama_waris']."\n";
    $daftar .= "   Tempat/Tgl Lahir: ".$d['t_lahir_waris']."\n";
    $daftar .= "   NIK: ".$d['nik_waris']."\n";
    $daftar .= "   Pekerjaan: ".$d['pekerjaan_waris']."\n";
    $daftar .= "   Alamat: ".$d['alamat_waris']."\n\n";
    $no++;
}

$templatePath = __DIR__ . '/sk_ahliwaris.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// set value utama
$tp->setValues([
    'nomor'           => $data['nomor'],
    'nama_kades'      => $data['nama_kades'],
    'nama_pemilik'    => $data['nama_pemilik'],
    'tgl_die'         => date('d-m-Y', strtotime($data['tgl_die'])),
    'desa'            => $data['desa'],
    'kecamatan'       => $data['kecamatan'],
    'kabupaten'       => $data['kabupaten'],
    'keperluan_waris' => $data['keperluan_waris'],
    'tanggal_surat'   => date('d-m-Y', strtotime($data['tanggal_surat'])),
    // isi daftar_waris ke placeholder yang Anda buat
    'nama_waris'      => $daftar, 
    't_lahir_waris'   => '', 
    'nik_waris'       => '', 
    'pekerjaan_waris' => '', 
    'alamat_waris'    => ''
]);

$filename = 'SK_AhliWaris_'.$data['id'].'.docx';
$output = __DIR__ . '/' . $filename;
$tp->saveAs($output);

header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Length: '.filesize($output));
readfile($output);
unlink($output);
exit;
