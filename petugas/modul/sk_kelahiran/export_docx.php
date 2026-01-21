<?php
// pastikan library PhpWord sudah diinstall
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// pastikan ada parameter id
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q  = mysqli_query($conn, "SELECT * FROM sk_kelahiran WHERE id = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die('Data tidak ditemukan di database.');
}

// pastikan file template ada di folder modul/sk_kelahiran/
$templatePath = __DIR__ . '/sk_kelahiran.docx';
if (!file_exists($templatePath)) {
    die('Template file tidak ditemukan di: ' . $templatePath);
}

// load template
$templateProcessor = new TemplateProcessor($templatePath);

// set nilai ke template
$templateProcessor->setValues([
    'nomor'          => $data['nomor'],
    'nama_kades'     => $data['nama_kades'],
    'nama_anak'      => $data['nama_anak'],
    'anak_ke'        => $data['anak_ke'],
    'gender'         => $data['gender'], // sudah enum "Laki-Laki" atau "Perempuan"
    'kabupaten'      => $data['kabupaten'],
    'tgl_lahir'      => date('d-m-Y', strtotime($data['tgl_lahir'])),
    'alamat_anak'    => $data['alamat_anak'],
    'penolong'       => $data['penolong'], // enum "Dukun Bayi","Dokter","Bidan"
    'alamat_penolong'=> $data['alamat_penolong'],
    'nik_ibu'        => $data['nik_ibu'],
    'nama_ibu'       => $data['nama_ibu'],
    't_lahir_ibu'    => $data['t_lahir_ibu'],
    'alamat_ibu'     => $data['alamat_ibu'],
    'nik_ayah'       => $data['nik_ayah'],
    'nama_ayah'      => $data['nama_ayah'],
    't_lahir_ayah'   => $data['t_lahir_ayah'],
    'alamat_ayah'    => $data['alamat_ayah'],
    'tanggal_surat'  => date('d-m-Y', strtotime($data['tanggal_surat']))
]);

// nama file hasil export
$filename = 'SK_Kelahiran_' . $data['id'] . '.docx';
$outputPath = __DIR__ . '/' . $filename;

// simpan hasil ke file sementara
$templateProcessor->saveAs($outputPath);

// kirim ke browser untuk download
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($outputPath));
readfile($outputPath);

// hapus file sementara
unlink($outputPath);
exit;
