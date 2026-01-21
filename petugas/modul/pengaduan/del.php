<?php
require_once __DIR__ . '/../../../config/app.php';
require_once ROOT_PATH . '/config/db_pdo.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        // Ambil nama file
        $stmtSelect = $pdo->prepare("SELECT attachment_path FROM complaints WHERE id = ?");
        $stmtSelect->execute([$id]);
        $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        if ($row && !empty($row['attachment_path'])) {
            $filePath = ROOT_PATH . '/uploads/complaint/' . basename($row['attachment_path']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus data
        $stmtDelete = $pdo->prepare("DELETE FROM complaints WHERE id = ?");
        $success = $stmtDelete->execute([$id]);

        echo json_encode(['success' => $success]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
exit;
