<?php
include '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

$delete = mysqli_query($conn, "DELETE FROM apbdesa WHERE id_apbdesa = '$id'");

header('Content-Type: application/json');
if ($delete) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}
