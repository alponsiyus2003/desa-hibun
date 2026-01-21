<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_surat = $_POST['id_surat'];
    $jenis_surat = $_POST['jenis_surat'];
    $status = $_POST['status'];
    $pesan = $_POST['pesan'];
    $action = $_POST['action']; // Pastikan ada action

    if ($action == 'update') {
        if ($jenis_surat == 'SK Menikah') {
            $query = "UPDATE surat_keterangan_menikah SET status = '$status', pesan = '$pesan' WHERE id_skm = '$id_surat'";
        } else if ($jenis_surat == 'SK Usaha') {
            $query = "UPDATE surat_keterangan_usaha SET status = '$status', pesan = '$pesan' WHERE id_surat = '$id_surat'";
        }
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
    } 
}

