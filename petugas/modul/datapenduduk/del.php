<?php
include '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

$delete = mysqli_query($conn, "DELETE FROM penduduk WHERE id_penduduk = '$id'");

header('Content-Type: application/json');
if ($delete) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}
