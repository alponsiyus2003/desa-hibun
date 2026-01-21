<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'desa_hibun');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('DSN', 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET);

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

if (!isset($pdo)) {
    try {
        $pdo = new PDO(DSN, DB_USER, DB_PASS, $pdoOptions);

    } catch (PDOException $e) {
        error_log("Database connection error: " . $e->getMessage()); // Log ke error.log
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Internal Server Error: Database connection failed.',
            'errors'  => ['database_connection' => $e->getMessage()]
        ]);
        exit;
    }
}
?>