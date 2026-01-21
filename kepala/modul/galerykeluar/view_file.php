<?php
$file_name = $_GET['file'];

$file_path = $_SERVER['DOCUMENT_ROOT'] . '/arsip-desa/petugas/modul/suratkeluar/uploads/' . $file_name;

if (file_exists($file_path)) {
    $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

    header('Content-Description: File Transfer');

    if (in_array($file_extension, ['pdf', 'jpg', 'jpeg', 'png', 'gif'])) {
        header('Content-Disposition: inline; filename="' . basename($file_name) . '"');
    } else {
        header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
    }
    switch ($file_extension) {
        case 'pdf':
            header('Content-Type: application/pdf');
            break;
        case 'jpg':
        case 'jpeg':
            header('Content-Type: image/jpeg');
            break;
        case 'png':
            header('Content-Type: image/png');
            break;
        case 'gif':
            header('Content-Type: image/gif');
            break;
        case 'doc':
        case 'docx':
            header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
            break;
        default:
            header('Content-Type: application/octet-stream');
            break;
    }

    // Mengirimkan file ke browser
    readfile($file_path);
    exit;
} else {
    echo "File tidak ditemukan.";
}
