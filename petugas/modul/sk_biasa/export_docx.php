<?php
function nl2numbering($text) {
    $lines = explode("\n", $text);
    $result = '';
    $no = 1;
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed !== '') {
            $result .= $no++ . '. ' . $trimmed . "\n";
        }
    }
    return $result;
}

require_once '../vendor/autoload.php';
include '../config/db.php';

use PhpOffice\PhpWord\TemplateProcessor;

if (!isset($_GET['id'])) {
    die('ID tidak ditemukan.');
}
$id = intval($_GET['id']);

// Ambil data surat dari database
$q = mysqli_query($conn, "SELECT * FROM sk_biasa WHERE id = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die('Data tidak ditemukan.');
}

// Proses tembusan dengan numbering
$tembusan = nl2numbering($data['tembusan']);

// Path template
$templatePath = __DIR__ . '/sk-biasa.docx';
if (!file_exists($templatePath)) {
    die('Template tidak ditemukan: ' . $templatePath);
}

$tp = new TemplateProcessor($templatePath);

// Set placeholder
$tp->setValues([
    'nomor'            => $data['nomor'],
    'tanggal'          => $data['tanggal'],
    'kepada'           => $data['kepada'],
    'sifat'            => $data['sifat'],
    'lampiran'         => $data['lampiran'],
    'hal'              => $data['hal'],
    'isi_surat'        => $data['isi_surat'],
    'nama_kades'       => $data['nama_kades'],
    'tembusan'         => $tembusan,
]);

// Simpan file
$filename = 'SK_Biasa_' . $data['id'] . '.docx';
$outputPath = __DIR__ . '/' . $filename;
$tp->saveAs($outputPath);

// Kirim file ke browser
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Content-Length: ' . filesize($outputPath));
readfile($outputPath);
unlink($outputPath);
exit;
