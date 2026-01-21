<?php
require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM sk_kematian WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    die('Data tidak ditemukan.');
}

$templatePath = __DIR__ . '/sk_kematian.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan di: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);
$tp->setValues([
    'nomor'          => $data['nomor'],
    'nama_kades'     => $data['nama_kades'],
    'nama'           => $data['nama'],
    'nik'            => $data['nik'],
    'no_kk'          => $data['no_kk'],
    't_lahir'        => $data['t_lahir'],
    'umur'           => $data['umur'],
    'gender'         => $data['gender'],
    'agama'          => $data['agama'],
    'status'         => $data['status'],
    'pekerjaan'      => $data['pekerjaan'],
    'alamat'         => $data['alamat'],
    'die_tanggal'    => date('d-m-Y', strtotime($data['die_tanggal'])),
    'die_kecamatan'  => $data['die_kecamatan'],
    'die_kab_kota'   => $data['die_kab_kota'],
    'die_provinsi'   => $data['die_provinsi'],
    'die_sebab'      => $data['die_sebab'],
    'die_surat_guna' => $data['die_surat_guna'],
    'tanggal_surat'  => date('d-m-Y', strtotime($data['tanggal_surat']))
]);

$filename = 'SK_Kematian_' . $data['id'] . '.docx';
$output = __DIR__ . '/' . $filename;
$tp->saveAs($output);

header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($output));
readfile($output);
unlink($output);
exit;
