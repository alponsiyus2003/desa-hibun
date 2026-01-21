<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "desa_hibun"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Fungsi ambil IP
if (!function_exists('getUserIP')) {
    function getUserIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
        return $_SERVER['REMOTE_ADDR'];
    }
}

$ip = getUserIP();
$tanggal = date("Y-m-d");

// Cek apakah sudah tercatat hari ini
$cek = $conn->query("SELECT * FROM pengunjung WHERE ip_address='$ip' AND tanggal='$tanggal'");
if ($cek->num_rows == 0) {
    $conn->query("INSERT INTO pengunjung (ip_address, tanggal) VALUES ('$ip', '$tanggal')");
}

// Hitung total pengunjung unik
$result = $conn->query("SELECT COUNT(DISTINCT ip_address, tanggal) AS total FROM pengunjung");
$data_pengunjung = $result->fetch_assoc();
$total_pengunjung = $data_pengunjung['total'];
?>
