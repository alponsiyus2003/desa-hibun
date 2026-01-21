<?php
session_start();

require_once('../../config/app.php');
require_once ROOT_PATH . '../config/db_pdo.php';
header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Terjadi kesalahan.',
    'data'    => null,
    'errors'  => []
];

// Ambil data POST - TAMBAHKAN RT, RW, DUSUN
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$rt = trim($_POST['rt'] ?? '');           // ✅ TAMBAH INI
$rw = trim($_POST['rw'] ?? '');           // ✅ TAMBAH INI
$dusun = trim($_POST['dusun'] ?? '');     // ✅ TAMBAH INI
$category = $_POST['category'] ?? '';
$complaint = trim($_POST['complaint'] ?? '');

// Validasi form
if (empty($name)) {
    $response['errors']['name'] = 'Nama tidak boleh kosong.';
} elseif (strlen($name) > 100) {
    $response['errors']['name'] = 'Nama maksimal 100 karakter.';
}

if (empty($phone)) {
    $response['errors']['phone'] = 'Nomor telepon tidak boleh kosong.';
} elseif (!preg_match('/^[0-9]+$/', $phone)) {
    $response['errors']['phone'] = 'Nomor telepon hanya boleh angka.';
} elseif (strlen($phone) < 8 || strlen($phone) > 15) {
    $response['errors']['phone'] = 'Panjang nomor telepon antara 8–15 digit.';
}

// ✅ VALIDASI RT, RW, DUSUN
if (empty($rt)) {
    $response['errors']['rt'] = 'RT tidak boleh kosong.';
}

if (empty($rw)) {
    $response['errors']['rw'] = 'RW tidak boleh kosong.';
}

if (empty($dusun)) {
    $response['errors']['dusun'] = 'Dusun tidak boleh kosong.';
}

if (empty($category)) {
    $response['errors']['category'] = 'Kategori pengaduan wajib dipilih.';
}

if (empty($complaint)) {
    $response['errors']['complaint'] = 'Isi pengaduan tidak boleh kosong.';
}

// Upload file jika ada
$attachment_info = null;

if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['attachment'];
    $file_tmp = $file['tmp_name'];
    $file_name = basename($file['name']);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $file_size = $file['size'];

    $upload_dir = ROOT_PATH . '../uploads/complaint/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
    $allowed_mime = ['image/jpeg', 'image/png', 'application/pdf'];

    $mime = mime_content_type($file_tmp);

    if (!in_array($file_ext, $allowed_ext) || !in_array($mime, $allowed_mime)) {
        $response['errors']['attachment'] = 'Format file harus JPG, PNG, atau PDF.';
    } elseif ($file_size > 5 * 1024 * 1024) {
        $response['errors']['attachment'] = 'Ukuran file maksimal 5MB.';
    } else {
        $new_file_name = uniqid('lampiran_') . '.' . $file_ext;
        $upload_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            $attachment_info = [
                'original_name' => $file_name,
                'new_name'      => $new_file_name,
                'db_path'       => '../uploads/complaint/' . $new_file_name,
                'size'          => $file_size,
                'type'          => $mime
            ];
        } else {
            $response['errors']['attachment'] = 'Gagal mengunggah file.';
        }
    }
} elseif (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE   => 'Ukuran file melebihi batas konfigurasi server.',
        UPLOAD_ERR_FORM_SIZE  => 'Ukuran file melebihi batas form.',
        UPLOAD_ERR_PARTIAL    => 'File hanya terunggah sebagian.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara tidak tersedia.',
        UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk.',
        UPLOAD_ERR_EXTENSION  => 'Upload dihentikan oleh ekstensi PHP.',
    ];
    $response['errors']['attachment'] = $uploadErrors[$_FILES['attachment']['error']] ?? 'Kesalahan saat upload file.';
}

// Simpan ke database jika tidak ada error
if (empty($response['errors'])) {
    try {
        // ✅ QUERY DIPERBAIKI - TAMBAHKAN RT, RW, DUSUN
        $stmt = $pdo->prepare("INSERT INTO complaints (name, phone, rt, rw, dusun, category, complaint_text, attachment_path) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $name,
            $phone,
            $rt,        // ✅ TAMBAH INI
            $rw,        // ✅ TAMBAH INI
            $dusun,     // ✅ TAMBAH INI
            $category,
            $complaint,
            $attachment_info['db_path'] ?? null
        ]);

        $_SESSION['flash_message'] = 'Pengaduan berhasil dikirim.';
        header('Location: ../../index.php');
        exit;
    } catch (PDOException $e) {
        echo "<script>
            alert('Gagal menyimpan data: " . addslashes($e->getMessage()) . "');
            window.history.back();
        </script>";
        exit;
    }
} else {
    echo "<script>
        alert('Validasi gagal: " . implode(', ', array_values($response['errors'])) . "');
        window.history.back();
    </script>";
    exit;
}