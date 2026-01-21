<?php
require_once __DIR__ . '/../../../config/app.php';
require_once ROOT_PATH . '/config/db_pdo.php';

header('Content-Type: application/json');

// Pastikan request method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Ambil data JSON dari body request
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

// Validasi data
if (!isset($data['ids']) || !is_array($data['ids']) || empty($data['ids'])) {
    echo json_encode(['success' => false, 'error' => 'No IDs provided']);
    exit;
}

$ids = $data['ids'];
$deletedCount = 0;
$errors = [];

try {
    // Loop untuk setiap ID
    foreach ($ids as $id) {
        // Sanitize ID
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if ($id === false) {
            $errors[] = "Invalid ID: $id";
            continue;
        }

        try {
            // Ambil nama file attachment
            $stmtSelect = $pdo->prepare("SELECT attachment_path FROM complaints WHERE id = ?");
            $stmtSelect->execute([$id]);
            $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);

            // Hapus file jika ada
            if ($row && !empty($row['attachment_path'])) {
                $filePath = ROOT_PATH . '/uploads/complaint/' . basename($row['attachment_path']);
                if (file_exists($filePath)) {
                    if (unlink($filePath)) {
                        error_log("File deleted: $filePath");
                    } else {
                        error_log("Failed to delete file: $filePath");
                    }
                }
            }

            // Hapus data dari database
            $stmtDelete = $pdo->prepare("DELETE FROM complaints WHERE id = ?");
            if ($stmtDelete->execute([$id])) {
                $deletedCount++;
            } else {
                $errors[] = "Failed to delete ID: $id";
            }
        } catch (PDOException $e) {
            $errors[] = "Error deleting ID $id: " . $e->getMessage();
            error_log("PDO Error for ID $id: " . $e->getMessage());
        }
    }

    // Response
    if ($deletedCount > 0) {
        $response = [
            'success' => true,
            'deleted' => $deletedCount,
            'total' => count($ids)
        ];
        
        if (!empty($errors)) {
            $response['errors'] = $errors;
        }
        
        echo json_encode($response);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'No data deleted',
            'errors' => $errors
        ]);
    }
} catch (Exception $e) {
    error_log("General error in del_multiple.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Server error: ' . $e->getMessage()
    ]);
}

exit;

