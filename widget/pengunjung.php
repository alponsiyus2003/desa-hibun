<?php 
include 'config/db.php';

$ip = $_SERVER['REMOTE_ADDR'];
$tanggal = date("Y-m-d");
$waktu = date("Y-m-d H:i:s");

// Cek apakah IP dan tanggal hari ini sudah tercatat
$cek = mysqli_query($conn, "SELECT * FROM pengunjung WHERE ip_address='$ip' AND tanggal='$tanggal'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "INSERT INTO pengunjung (ip_address, tanggal, waktu) VALUES ('$ip', '$tanggal', '$waktu')");
} else {
    mysqli_query($conn, "UPDATE pengunjung SET waktu='$waktu' WHERE ip_address='$ip' AND tanggal='$tanggal'");
}

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung"))['total'];
$today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as today FROM pengunjung WHERE tanggal = '$tanggal'"))['today'];
$waktu_online = date("Y-m-d H:i:s", strtotime('-5 minutes'));
$online = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as online FROM pengunjung WHERE waktu >= '$waktu_online'"))['online'];

$data_hari = [];
$data_total = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date("Y-m-d", strtotime("-$i days"));
    $hari = date("D", strtotime($tgl));
    $query = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung WHERE tanggal = '$tgl'");
    $result = mysqli_fetch_assoc($query);
    $data_hari[] = $hari;
    $data_total[] = $result['total'];
}
?>

<style>
  .btn-statistik {
    position: fixed !important;
    left: 15px !important;
    bottom: 15px !important; /* Dinaikkan sedikit */
    z-index: 10001 !important;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 16px;
    font-weight: 500;
    padding: 10px 14px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    color: white;
  }

  .btn-statistik:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
  }

  .btn-statistik i {
    font-size: 16px;
  }

  .statistik-info {
    position: fixed !important;
    left: 15px !important;
    bottom: 70px !important; /* Disesuaikan dengan tombol */
    width: 250px;
    background: #ffffff;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    display: none;
    z-index: 10002 !important;
    transition: all 0.3s ease;
  }

  .btn-statistik:hover + .statistik-info,
  .statistik-info:hover {
    display: block;
  }

  .statistik-info h6 {
    margin-bottom: 10px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
  }

  .statistik-info p {
    margin-bottom: 6px;
    color: #34495e;
    font-size: 13px;
  }

  /* Responsive untuk Tablet */
  @media (max-width: 768px) {
    .btn-statistik {
      left: 12px !important;
      bottom: 15px !important;
      font-size: 14px;
      padding: 9px 12px;
      gap: 5px;
    }

    .btn-statistik i {
      font-size: 14px;
    }

    .btn-statistik .fw-bold {
      display: none;
    }

    .statistik-info {
      left: 12px !important;
      bottom: 65px !important;
      width: 220px;
      padding: 12px;
    }

    .statistik-info h6 {
      font-size: 13px;
      margin-bottom: 8px;
    }

    .statistik-info p {
      margin-bottom: 5px;
      font-size: 12px;
    }
  }

  /* Responsive untuk Mobile */
  @media (max-width: 480px) {
    .btn-statistik {
      left: 10px !important;
      bottom: 12px !important;
      font-size: 13px;
      padding: 8px 10px;
    }

    .statistik-info {
      left: 10px !important;
      bottom: 60px !important;
      width: 200px;
      padding: 10px;
    }
  }
</style>

<!-- Tombol Statistik -->
<div class="btn-statistik btn btn-success">
  <i class="fa fa-users"></i> <span class="fw-bold">Pengunjung</span>
</div>

<!-- Informasi Statistik -->
<div class="statistik-info">
  <h6>Statistik Pengunjung</h6>
  <p>📊 Total: <b><?= number_format($total) ?></b></p>
  <p>📅 Hari Ini: <b><?= number_format($today) ?></b></p>
  <p>🟢 Online: <b><?= $online ?></b></p>
</div>