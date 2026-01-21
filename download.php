<?php
$folder = 'uploads/lampiran/';

if (!isset($_GET['file']) || empty($_GET['file'])) {
    die("Parameter file tidak valid.");
}

$filename = basename($_GET['file']);
$filepath = $folder . $filename;

if (file_exists($filepath) && is_file($filepath)) {
    $mime = mime_content_type($filepath);

    header('Content-Description: File Transfer');
    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
} else {
    echo "<h3 style='text-align:center;color:red;'>File tidak ditemukan.</h3>";
}
?>
