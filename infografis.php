<?php
session_start();
include('config/db.php');
include 'header.php'; // HANYA SEKALI

// ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = $result_banner ? mysqli_fetch_all($result_banner, MYSQLI_ASSOC) : [];

// ==================== AMBIL DATA INFOGRAFIS PENDUDUK ====================
// Ambil semua tahun dari database
$tahunList = [];
$tahunQuery = mysqli_query($conn, "SELECT DISTINCT tahun FROM infografis ORDER BY tahun DESC");
if ($tahunQuery) {
  while ($row = mysqli_fetch_assoc($tahunQuery)) {
    $tahunList[] = $row['tahun'];
  }
}

// Tentukan tahun aktif (default: tahun terbaru di DB)
if (isset($_GET['tahun']) && $_GET['tahun'] !== '') {
  $tahun = (int)$_GET['tahun'];
} else {
  $tahunRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(tahun) as tahun_terbaru FROM infografis"));
  $tahun = isset($tahunRow['tahun_terbaru']) ? (int)$tahunRow['tahun_terbaru'] : (int)date('Y');
}

// Ambil data ringkasan berdasarkan tahun yang dipilih
$q = mysqli_query($conn, "SELECT 
    total_jiwa AS total_penduduk,
    jumlah_laki AS laki,
    jumlah_perempuan AS perempuan,
    dusun AS jumlah_dusun,
    total_rumah,
    total_kk,
    jumlah_rt_rw
  FROM infografis
  WHERE tahun = '$tahun'
  LIMIT 1");

$ringkas = $q ? mysqli_fetch_assoc($q) : null;

if (!$ringkas) {
  $ringkas = [
    'total_penduduk' => 0,
    'laki' => 0,
    'perempuan' => 0,
    'jumlah_dusun' => 0,
    'total_rumah' => 0,
    'total_kk' => 0,
    'jumlah_rt_rw' => '0'
  ];
}

// ==================== AMBIL DATA PENDIDIKAN ====================
$query = "SELECT nama_pendidikan, jumlah as total FROM pendidikan ORDER BY nama_pendidikan ASC";
$result = mysqli_query($conn, $query);
$pendidikan = [];
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $pendidikan[] = $row;
  }
}

$query_top6 = "SELECT nama_pendidikan, jumlah as total FROM pendidikan ORDER BY jumlah DESC LIMIT 6";
$top6 = mysqli_query($conn, $query_top6);
$terbanyak = [];
if ($top6) {
  while ($row = mysqli_fetch_assoc($top6)) {
    $terbanyak[] = $row;
  }
}

// ==================== AMBIL DATA ETNIS ====================
$query_etnis = mysqli_query($conn, "SELECT nama_etnis, jumlah_l, jumlah_p, total FROM etnis ORDER BY total DESC");
$labels_etnis = [];
$dataL_etnis = [];
$dataP_etnis = [];
$dataTotal_etnis = [];
$grand_total_l_etnis = 0;
$grand_total_p_etnis = 0;
$grand_total_etnis = 0;

if ($query_etnis) {
  while ($row = mysqli_fetch_assoc($query_etnis)) {
    $labels_etnis[] = $row['nama_etnis'];
    $dataL_etnis[] = (int)$row['jumlah_l'];
    $dataP_etnis[] = (int)$row['jumlah_p'];
    $dataTotal_etnis[] = (int)$row['total'];
    $grand_total_l_etnis += (int)$row['jumlah_l'];
    $grand_total_p_etnis += (int)$row['jumlah_p'];
    $grand_total_etnis += (int)$row['total'];
  }
}

// ==================== AMBIL DATA DISABILITAS ====================
$query_disabilitas = mysqli_query($conn, "SELECT * FROM disabilitas ORDER BY id ASC");
$data_disabilitas = [];
$total_per_jenis_disabilitas = [];
$total_laki_disabilitas = 0;
$total_perempuan_disabilitas = 0;

if ($query_disabilitas) {
  while ($row = mysqli_fetch_assoc($query_disabilitas)) {
    $jenis = $row['jenis_cacat'];
    $total_l = (int)$row['jumlah_l'];
    $total_p = (int)$row['jumlah_p'];

    if (!isset($data_disabilitas[$jenis])) {
      $data_disabilitas[$jenis] = ['L' => 0, 'P' => 0];
    }

    $data_disabilitas[$jenis]['L'] = $total_l;
    $data_disabilitas[$jenis]['P'] = $total_p;

    $total_per_jenis_disabilitas[$jenis] = $total_l + $total_p;
    $total_laki_disabilitas += $total_l;
    $total_perempuan_disabilitas += $total_p;
  }
}

$total_penduduk_disabilitas = $total_laki_disabilitas + $total_perempuan_disabilitas;
$labels_disabilitas = array_keys($data_disabilitas);
$laki_disabilitas = array_map(fn($x) => $x['L'], $data_disabilitas);
$perempuan_disabilitas = array_map(fn($x) => $x['P'], $data_disabilitas);
$totals_disabilitas = array_values($total_per_jenis_disabilitas);

// ==================== AMBIL DATA MATA PENCAHARIAN ====================
$query_pekerjaan = mysqli_query($conn, "SELECT nama_mata_pencaharian, jumlah FROM mata_pencaharian ORDER BY jumlah DESC");
$labels_pekerjaan = [];
$data_pekerjaan = [];
$total_penduduk_pekerjaan = 0;

if ($query_pekerjaan) {
  while ($row = mysqli_fetch_assoc($query_pekerjaan)) {
    $labels_pekerjaan[] = $row['nama_mata_pencaharian'];
    $data_pekerjaan[] = (int)$row['jumlah'];
    $total_penduduk_pekerjaan += (int)$row['jumlah'];
  }
}
$jumlah_kategori_pekerjaan = count($labels_pekerjaan);
$pekerjaan_tertinggi = !empty($labels_pekerjaan) ? $labels_pekerjaan[0] : '-';

// ==================== AMBIL DATA UMUR ====================
$query_umur = "SELECT umur_label, SUM(laki_laki) AS laki, SUM(perempuan) AS perempuan 
               FROM umur_penduduk 
               GROUP BY umur_label 
               ORDER BY umur_label ASC";
$result_umur = mysqli_query($conn, $query_umur);
$labelsUmur = [];
$dataLU = [];
$dataPU = [];
$total_laki_umur = 0;
$total_perempuan_umur = 0;

if ($result_umur) {
  while ($row = mysqli_fetch_assoc($result_umur)) {
    $labelsUmur[] = $row['umur_label'];
    $dataLU[] = (int)$row['laki'];
    $dataPU[] = (int)$row['perempuan'];
    $total_laki_umur += (int)$row['laki'];
    $total_perempuan_umur += (int)$row['perempuan'];
  }
}
$total_penduduk_umur = $total_laki_umur + $total_perempuan_umur;

// ==================== AMBIL DATA AGAMA ====================
$query_agama = mysqli_query($conn, "SELECT agama, 
    SUM(laki_laki) as total_laki, 
    SUM(perempuan) as total_perempuan, 
    SUM(laki_laki + perempuan) as total_semua 
  FROM agama_desa 
  GROUP BY agama 
  ORDER BY total_semua DESC");

$agama_labels = [];
$laki_data_agama = [];
$perempuan_data_agama = [];
$total_data_agama = [];

if ($query_agama) {
  while ($row = mysqli_fetch_assoc($query_agama)) {
    $agama_labels[] = $row['agama'];
    $laki_data_agama[] = (int)$row['total_laki'];
    $perempuan_data_agama[] = (int)$row['total_perempuan'];
    $total_data_agama[] = (int)$row['total_semua'];
  }
}

$query_total_agama = mysqli_query($conn, "SELECT 
  SUM(laki_laki) as total_laki, 
  SUM(perempuan) as total_perempuan, 
  SUM(laki_laki + perempuan) as total_semua 
  FROM agama_desa");

$total_row_agama = $query_total_agama ? mysqli_fetch_assoc($query_total_agama) : [];
$total_laki_agama = $total_row_agama['total_laki'] ?? 0;
$total_perempuan_agama = $total_row_agama['total_perempuan'] ?? 0;
$total_semua_agama = $total_row_agama['total_semua'] ?? 0;

// ==================== AMBIL DATA LEMBAGA PENDIDIKAN ====================
$query_lembaga = mysqli_query($conn, "SELECT * FROM lembaga_pendidikan ORDER BY id ASC");
$nama_sekolah = [];
$jumlah_murid_lembaga = [];
$pns_data = [];
$honorer_data = [];
$total_murid_lembaga = 0;
$total_pengajar = 0;
$total_pns = 0;
$total_honorer = 0;
$swasta_count = 0;
$pemerintah_count = 0;

if ($query_lembaga) {
  while ($row = mysqli_fetch_assoc($query_lembaga)) {
    $nama_sekolah[] = $row['nama_sekolah'];
    $jumlah_murid_lembaga[] = (int)$row['jumlah_murid'];
    $pns_data[] = (int)$row['pns'];
    $honorer_data[] = (int)$row['honorer'];

    $total_murid_lembaga += (int)$row['jumlah_murid'];
    $total_pengajar += (int)$row['tenaga_pengajar'];
    $total_pns += (int)$row['pns'];
    $total_honorer += (int)$row['honorer'];

    if (strtolower($row['kepemilikan']) == 'swasta') $swasta_count++;
    if (strtolower($row['kepemilikan']) == 'pemerintah') $pemerintah_count++;
  }
}
$total_sekolah = count($nama_sekolah);
?>

<style>
/* ========== GLOBAL FIXES FOR MOBILE JUMPING ========== */
html { scroll-behavior: smooth; }
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f8f9fa;
  overflow-x: hidden;
}
section, .container {
  position: relative;
  width: 100%;
  max-width: 100%;
}

/* ==================== BANNER (SAMA STYLE) ==================== */
#hero {
  position: relative;
  width: 100%;
  background: #f8f9fa;
  overflow: hidden;
  margin-top: 70px;
}

/* Desktop: full width slideshow */
.hero-slider-container {
  position: relative;
  width: 100%;
  height: 100vh;
  overflow: hidden;
}

.hero-slide {
  position: absolute;
  top: 0;
  left: 100%;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: left 1s ease-in-out;
}

.hero-slide.active { left: 0; }
.hero-slide.prev { left: -100%; }

.hero-slide::before {
  display: none;
}

/* Mobile: card slider */
.mobile-banner-scroll { display: none; }

@media (max-width: 768px) {
  .hero-slider-container { display: none !important; }
  #hero { padding: 15px 0; margin-top: 65px; }

  .mobile-banner-scroll {
    display: block;
    width: 100%;
    overflow: hidden;
    padding: 0 15px;
  }

  .mobile-banner-wrapper {
    display: flex;
    gap: 15px;
    transition: transform 0.8s ease-in-out;
  }

  .mobile-banner-card {
    flex: 0 0 100%;
    min-width: 100%;
    height: 250px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    background-size: cover;
    background-position: center;
    position: relative;
  }
  
 .mobile-banner-card::before {
  display: none;
  }
}

/* ========== SECTION SPACING FIXES ========== */
.section-spacing { padding: 80px 0; margin: 0; }
.section-spacing:first-of-type { padding-top: 40px; }

/* ========== UNIVERSAL TITLE STYLING ========== */
.section-title-universal {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
  z-index: 1;
}
.section-title-universal h2 {
  display: inline-block;
  position: relative;
  font-weight: bold;
  margin-bottom: 10px;
  font-size: 2rem;
  background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.title-underline-universal {
  width: 300px;
  height: 4px;
  background: linear-gradient(135deg, #3d9bedff 0%, #2ea3a9ff 100%);
  margin: 10px auto 0;
  border-radius: 2px;
  animation: expandShrinkUniversal 2s ease-in-out infinite;
}
@keyframes expandShrinkUniversal {
  0%, 100% { width: 300px; opacity: 1; }
  50% { width: 450px; opacity: 0.8; }
}
.section-title-universal .subtitle {
  color: #000000;
  font-size: 1.1rem;
  margin-top: 15px;
  font-weight: 400;
}

/* ========== CHART CONTAINER UNIVERSAL ========== */
.chart-container-universal { position: relative; width: 100%; height: 400px; margin: 20px 0; }
.chart-wrapper-universal { position: relative; width: 100%; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; }

/* ========== CARD UNIVERSAL STYLING ========== */
.card-universal {
  background: white;
  border-radius: 15px;
  padding: 30px 20px;
  border: 2px solid #058fbdff !important;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  position: relative;
  overflow: hidden;
  height: 100%;
  text-align: center;
  margin-bottom: 20px;
}
.card-universal:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 40px rgba(10, 160, 122, 0.2);
  border-color: #4791ecff !important;
}

/* ========== STATS CARD UNIVERSAL ========== */
.stat-card-universal {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  position: relative;
  min-height: 160px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.stat-card-universal:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
.stat-icon-universal { font-size: 40px; margin-bottom: 12px; }
.stat-number-universal { font-size: 32px; font-weight: bold; color: #212529; margin: 8px 0; }
.stat-label-universal { font-size: 13px; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0; font-weight: 600; }

/* ========== MOBILE SPECIFIC FIXES ========== */
@media (max-width: 768px) {
  .section-spacing { padding: 60px 0; }
  .section-title-universal h2 { font-size: 1.5rem; }
  .title-underline-universal { width: 200px; }
  @keyframes expandShrinkUniversal {
    0%, 100% { width: 200px; }
    50% { width: 300px; }
  }
  .chart-container-universal { height: 350px; }
  .container { padding-left: 15px; padding-right: 15px; max-width: 100%; overflow-x: hidden; }
  .chart-wrapper-universal { margin: 0 -15px; padding: 0 15px; }
  .stat-number-universal { font-size: 26px; }
  .stat-icon-universal { font-size: 32px; }
}
@media (max-width: 480px) {
  .card-universal { padding: 20px 15px; }
  .section-spacing { padding: 40px 0; }
  .stat-card-universal { padding: 20px; min-height: 140px; }
}

/* ========== EDUCATION SECTION SPECIFIC ========== */
.education-main-title {
  position: relative;
  display: inline-block;
  background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.badge-circle-custom {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 50px; height: 50px;
  border-radius: 50%;
  color: #000000;
  font-size: 1.5rem;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: transform 0.3s ease;
}
.card-top6 {
  background-color: #ffffff;
  transition: all 0.3s ease;
  min-height: 220px;
  max-height: 220px;
  display: flex;
  flex-direction: column;
}
.card-top6:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
.card-statistik {
  background-color: #ffffff;
  transition: all 0.3s ease;
  min-height: 200px;
}
.card-statistik:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }

/* ========== YEAR SELECTOR ========== */
.year-selector-wrapper-infografis { display: inline-block; position: relative; margin-bottom: 40px; }
.year-dropdown-infografis {
  background: transparent;
  color: #4791ecff;
  padding: 10px 20px;
  border: 2px solid #4791ecff;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 200px;
}

/* Scrollbar */
.chart-wrapper-universal::-webkit-scrollbar { height: 8px; }
.chart-wrapper-universal::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
.chart-wrapper-universal::-webkit-scrollbar-thumb { background: #667eea; border-radius: 10px; }
.chart-wrapper-universal::-webkit-scrollbar-thumb:hover { background: #764ba2; }
</style>

<!-- ==================== HERO / BANNER ==================== -->
<section id="hero">

  <!-- Desktop -->
  <div class="hero-slider-container">
    <?php if (!empty($banners)) : ?>
      <?php $first = true; foreach ($banners as $banner): ?>
        <?php $banner_url = htmlspecialchars($banner['banner_path']); ?>
        <div class="hero-slide <?= $first ? 'active' : '' ?>" style="background-image: url('<?= $banner_url; ?>');"></div>
      <?php $first = false; endforeach; ?>
    <?php else: ?>
      <div class="hero-slide active" style="background-image: url('assets/img/banner/default.jpg');"></div>
    <?php endif; ?>
  </div>

  <!-- Mobile -->
  <div class="mobile-banner-scroll">
    <div class="mobile-banner-wrapper" id="mobileSlider">
      <?php if (!empty($banners)) : ?>
        <?php foreach ($banners as $banner): ?>
          <?php $banner_url = htmlspecialchars($banner['banner_path']); ?>
          <div class="mobile-banner-card" style="background-image: url('<?= $banner_url; ?>');"></div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="mobile-banner-card" style="background-image: url('assets/img/banner/default.jpg');"></div>
      <?php endif; ?>
    </div>
  </div>

</section>

<!-- ==================== SECTION INFOGRAFIS PENDUDUK ==================== -->
<section class="section-spacing" id="infografis-penduduk">
  <div class="container">
    <div class="section-title-universal">
      <h2><i class="bi bi-people-fill me-2"></i>Infografis Penduduk</h2>
      <div class="title-underline-universal"></div>
      <p class="subtitle">Data Kependudukan Desa</p>
    </div>

    <div class="text-center">
      <div class="year-selector-wrapper-infografis">
        <form method="GET" action="#infografis-penduduk">
          <select name="tahun" class="year-dropdown-infografis" onchange="this.form.submit()">
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= (int)$t ?>" <?= ((int)$t === (int)$tahun) ? 'selected' : '' ?>>
                Tahun <?= htmlspecialchars($t) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/peoples.png" alt="Total Penduduk" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Total Penduduk</h6>
          <h5><?= number_format((int)$ringkas['total_penduduk'], 0, ',', '.') ?> Jiwa</h5>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/male.png" alt="Laki-Laki" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Laki-Laki</h6>
          <h5><?= number_format((int)$ringkas['laki'], 0, ',', '.') ?> Jiwa</h5>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/female.png" alt="Perempuan" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Perempuan</h6>
          <h5><?= number_format((int)$ringkas['perempuan'], 0, ',', '.') ?> Jiwa</h5>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/villages.png" alt="Jumlah Dusun" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Jumlah Dusun</h6>
          <h5><?= htmlspecialchars($ringkas['jumlah_dusun']) ?> Dusun</h5>
        </div>
      </div>
    </div>

    <div class="row justify-content-center g-4">
      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/house.png" alt="Total Rumah" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Total Rumah</h6>
          <h5><?= number_format((int)$ringkas['total_rumah'], 0, ',', '.') ?> Unit</h5>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/family.png" alt="Total KK" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Total Kepala Keluarga</h6>
          <h5><?= number_format((int)$ringkas['total_kk'], 0, ',', '.') ?> KK</h5>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card-universal">
          <div style="margin: 20px auto; width: 70px; height: 70px;">
            <img src="assets/img/ikon/home.png" alt="Jumlah RT/RW" style="width:100%;height:100%;object-fit:contain;">
          </div>
          <h6>Jumlah RT/RW</h6>
          <h5><?= htmlspecialchars($ringkas['jumlah_rt_rw']) ?></h5>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== DATA PENDIDIKAN ==================== -->
<main class="container section-spacing">
  <div class="section-title-universal">
    <h2 class="education-main-title"><i class="bi bi-mortarboard-fill me-2"></i>Data Pendidikan Penduduk</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Informasi tingkat pendidikan masyarakat</p>
  </div>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card shadow-lg border-0 rounded-4 h-100">
        <div class="card-header bg-gradient text-white rounded-top-4 py-3"
             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Data Lengkap Pendidikan</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
            <table class="table table-hover mb-0">
              <thead class="sticky-top bg-light">
                <tr>
                  <th class="text-center" style="width: 50px;">#</th>
                  <th>Pendidikan</th>
                  <th class="text-end" style="width: 100px;">Jumlah</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($pendidikan)): ?>
                  <?php $no = 1; foreach ($pendidikan as $p): ?>
                    <tr class="align-middle">
                      <td class="text-center text-muted"><?= $no++ ?></td>
                      <td><span class="fw-semibold"><?= htmlspecialchars($p['nama_pendidikan']) ?></span></td>
                      <td class="text-end">
                        <span class="badge bg-primary rounded-pill px-3 py-2"><?= number_format((int)$p['total']) ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-1 d-block mb-2"></i>Tidak ada data
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card shadow-lg border-0 rounded-4 h-100">
        <div class="card-header bg-gradient text-white rounded-top-4 py-3"
             style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
          <h5 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2"></i>Top 6 Pendidikan Terbanyak</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <?php if (!empty($terbanyak)): ?>
              <?php
              $borderColors = ['#9333ea', '#dc2626', '#06b6d4', '#10b981', '#f59e0b', '#6366f1'];
              $badgeColors = ['#667eea', '#f5576c', '#00f2fe', '#18dd2cff', '#fee140', '#8b5cf6'];
              ?>
              <?php foreach ($terbanyak as $index => $t): ?>
                <div class="col-md-6">
                  <div class="card-top6 shadow-sm rounded-4" style="border: 3px solid <?= $borderColors[$index] ?> !important;">
                    <div class="card-body text-center py-4">
                      <div class="mb-3">
                        <span class="badge-circle-custom" style="background-color: <?= $badgeColors[$index] ?>;"><?= $index + 1 ?></span>
                      </div>
                      <h6 class="mb-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">
                        <?= htmlspecialchars($t['nama_pendidikan']) ?>
                      </h6>
                      <div class="display-5 fw-bold mb-2"><?= number_format((int)$t['total']) ?></div>
                      <p class="small mb-0"><i class="bi bi-people-fill me-1"></i>Penduduk</p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-12">
                <div class="text-center py-5 text-muted">
                  <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                  <p class="mb-0">Tidak ada data tersedia</p>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-4">
    <div class="col-md-4">
      <div class="card-statistik shadow-sm rounded-4 text-center p-4" style="border: 3px solid #667eea !important;">
        <i class="bi bi-mortarboard-fill fs-1 mb-3 d-block" style="color: #667eea;"></i>
        <h3 class="fw-bold mb-1">
          <?php
          $total_penduduk_pendidikan = array_sum(array_map(fn($x) => (int)$x['total'], $pendidikan));
          echo number_format($total_penduduk_pendidikan);
          ?>
        </h3>
        <p class="mb-0">Total Penduduk</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card-statistik shadow-sm rounded-4 text-center p-4" style="border: 3px solid #f5576c !important;">
        <i class="bi bi-bookshelf fs-1 mb-3 d-block" style="color: #f5576c;"></i>
        <h3 class="fw-bold mb-1"><?= count($pendidikan) ?></h3>
        <p class="mb-0">Kategori Pendidikan</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card-statistik shadow-sm rounded-4 text-center p-4" style="border: 3px solid #00f2fe !important;">
        <i class="bi bi-graph-up-arrow fs-1 mb-3 d-block" style="color: #00f2fe;"></i>
        <h3 class="fw-bold mb-1"><?= !empty($terbanyak) ? htmlspecialchars($terbanyak[0]['nama_pendidikan']) : '-' ?></h3>
        <p class="mb-0">Pendidikan Tertinggi</p>
      </div>
    </div>
  </div>
</main>

<!-- ==================== ETNIS ==================== -->
<?php if (!empty($labels_etnis)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-people-fill me-2"></i>Data Penduduk Berdasarkan Etnis</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Distribusi penduduk berdasarkan suku bangsa</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-gradient text-white rounded-top-4 py-3"
         style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);">
      <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill me-2"></i>Grafik Distribusi Etnis</h5>
    </div>
    <div class="card-body p-4">
      <div class="chart-wrapper-universal">
        <div class="chart-container-universal">
          <canvas id="etnisChart"></canvas>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #3b82f6 !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #3b82f6;"></i>
            <div class="stat-number-universal"><?= number_format($grand_total_etnis) ?></div>
            <p class="stat-label-universal">Total Penduduk</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #06b6d4 !important;">
            <i class="bi bi-gender-male stat-icon-universal" style="color: #06b6d4;"></i>
            <div class="stat-number-universal"><?= number_format($grand_total_l_etnis) ?></div>
            <p class="stat-label-universal">Laki-Laki</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #ec4899 !important;">
            <i class="bi bi-gender-female stat-icon-universal" style="color: #ec4899;"></i>
            <div class="stat-number-universal"><?= number_format($grand_total_p_etnis) ?></div>
            <p class="stat-label-universal">Perempuan</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==================== DISABILITAS ==================== -->
<?php if (!empty($labels_disabilitas)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-clipboard-data-fill me-2"></i>Infografis Disabilitas</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Informasi data disabilitas masyarakat</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="chart-wrapper-universal">
        <div class="chart-container-universal">
          <canvas id="pieChartDisabilitas"></canvas>
        </div>
      </div>

      <div class="chart-wrapper-universal">
        <div class="chart-container-universal" style="height: 450px;">
          <canvas id="barChartDisabilitas"></canvas>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #667eea !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #667eea;"></i>
            <div class="stat-number-universal"><?= number_format($total_penduduk_disabilitas) ?></div>
            <p class="stat-label-universal">Total Disabilitas</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #17a2b8 !important;">
            <i class="bi bi-gender-male stat-icon-universal" style="color: #17a2b8;"></i>
            <div class="stat-number-universal"><?= number_format($total_laki_disabilitas) ?></div>
            <p class="stat-label-universal">Laki-laki</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #dc3545 !important;">
            <i class="bi bi-gender-female stat-icon-universal" style="color: #dc3545;"></i>
            <div class="stat-number-universal"><?= number_format($total_perempuan_disabilitas) ?></div>
            <p class="stat-label-universal">Perempuan</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==================== MATA PENCAHARIAN ==================== -->
<?php if (!empty($labels_pekerjaan)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-briefcase-fill me-2"></i>Infografis Mata Pencaharian</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Informasi data mata pencaharian masyarakat</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="chart-wrapper-universal">
        <div class="chart-container-universal">
          <canvas id="mataPencaharianChart"></canvas>
        </div>
      </div>

      <div class="chart-wrapper-universal">
        <div class="chart-container-universal" style="height: 450px;">
          <canvas id="barChartPekerjaan"></canvas>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #667eea !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #667eea;"></i>
            <div class="stat-number-universal"><?= number_format($total_penduduk_pekerjaan) ?></div>
            <p class="stat-label-universal">Total Penduduk</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #f5576c !important;">
            <i class="bi bi-card-list stat-icon-universal" style="color: #f5576c;"></i>
            <div class="stat-number-universal"><?= $jumlah_kategori_pekerjaan ?></div>
            <p class="stat-label-universal">Kategori Pekerjaan</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #84cc16 !important;">
            <i class="bi bi-award-fill stat-icon-universal" style="color: #84cc16;"></i>
            <div class="stat-number-universal" style="font-size: 22px; line-height: 1.3;">
              <?= htmlspecialchars($pekerjaan_tertinggi) ?>
            </div>
            <p class="stat-label-universal">Pekerjaan Tertinggi</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==================== UMUR ==================== -->
<?php if (!empty($labelsUmur)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-graph-up-arrow me-2"></i>Infografis Umur Penduduk</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Distribusi umur penduduk berdasarkan kategori usia</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="chart-wrapper-universal">
        <div class="chart-container-universal" style="height: 500px;">
          <canvas id="umurChart"></canvas>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #667eea !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #667eea;"></i>
            <div class="stat-number-universal"><?= number_format($total_penduduk_umur) ?></div>
            <p class="stat-label-universal">Total Penduduk</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #36a2eb !important;">
            <i class="bi bi-gender-male stat-icon-universal" style="color: #36a2eb;"></i>
            <div class="stat-number-universal"><?= number_format($total_laki_umur) ?></div>
            <p class="stat-label-universal">Laki-laki</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #ff6384 !important;">
            <i class="bi bi-gender-female stat-icon-universal" style="color: #ff6384;"></i>
            <div class="stat-number-universal"><?= number_format($total_perempuan_umur) ?></div>
            <p class="stat-label-universal">Perempuan</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==================== AGAMA ==================== -->
<?php if (!empty($agama_labels)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-pie-chart-fill me-2"></i>Infografis Data Agama</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Distribusi pemeluk agama berdasarkan gender</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="row g-4 mb-4">
        <div class="col-md-6">
          <div class="chart-wrapper-universal">
            <div class="chart-container-universal">
              <canvas id="agamaPieChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="chart-wrapper-universal">
            <div class="chart-container-universal">
              <canvas id="genderBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #667eea !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #667eea;"></i>
            <div class="stat-number-universal"><?= number_format($total_semua_agama) ?></div>
            <p class="stat-label-universal">Total Keseluruhan</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #36a2eb !important;">
            <i class="bi bi-gender-male stat-icon-universal" style="color: #36a2eb;"></i>
            <div class="stat-number-universal"><?= number_format($total_laki_agama) ?></div>
            <p class="stat-label-universal">Laki-laki</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card-universal" style="border: 3px solid #ff6384 !important;">
            <i class="bi bi-gender-female stat-icon-universal" style="color: #ff6384;"></i>
            <div class="stat-number-universal"><?= number_format($total_perempuan_agama) ?></div>
            <p class="stat-label-universal">Perempuan</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>

<!-- ==================== LEMBAGA PENDIDIKAN ==================== -->
<?php if (!empty($nama_sekolah)): ?>
<div class="container section-spacing">
  <div class="section-title-universal">
    <h2><i class="bi bi-building me-2"></i>Infografis Lembaga Pendidikan</h2>
    <div class="title-underline-universal"></div>
    <p class="subtitle">Data statistik lembaga pendidikan di wilayah</p>
  </div>

  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="row g-4 mb-4">
        <div class="col-md-6">
          <div class="chart-wrapper-universal">
            <div class="chart-container-universal">
              <canvas id="kepemilikanPieChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="chart-wrapper-universal">
            <div class="chart-container-universal">
              <canvas id="pengajarBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="chart-wrapper-universal">
        <div class="chart-container-universal" style="height: 450px;">
          <canvas id="muridBarChart"></canvas>
        </div>
      </div>

      <div class="row g-4 mt-4">
        <div class="col-md-2-4">
          <div class="stat-card-universal" style="border: 3px solid #667eea !important;">
            <i class="bi bi-building stat-icon-universal" style="color: #667eea;"></i>
            <div class="stat-number-universal"><?= number_format($total_sekolah) ?></div>
            <p class="stat-label-universal">Total Sekolah</p>
          </div>
        </div>
        <div class="col-md-2-4">
          <div class="stat-card-universal" style="border: 3px solid #4bc0c0 !important;">
            <i class="bi bi-people-fill stat-icon-universal" style="color: #4bc0c0;"></i>
            <div class="stat-number-universal"><?= number_format($total_murid_lembaga) ?></div>
            <p class="stat-label-universal">Total Murid</p>
          </div>
        </div>
        <div class="col-md-2-4">
          <div class="stat-card-universal" style="border: 3px solid #36a2eb !important;">
            <i class="bi bi-person-workspace stat-icon-universal" style="color: #36a2eb;"></i>
            <div class="stat-number-universal"><?= number_format($total_pengajar) ?></div>
            <p class="stat-label-universal">Tenaga Pengajar</p>
          </div>
        </div>
        <div class="col-md-2-4">
          <div class="stat-card-universal" style="border: 3px solid #ff9f40 !important;">
            <i class="bi bi-award-fill stat-icon-universal" style="color: #ff9f40;"></i>
            <div class="stat-number-universal"><?= number_format($total_pns) ?></div>
            <p class="stat-label-universal">PNS</p>
          </div>
        </div>
        <div class="col-md-2-4">
          <div class="stat-card-universal" style="border: 3px solid #ff6384 !important;">
            <i class="bi bi-person-badge stat-icon-universal" style="color: #ff6384;"></i>
            <div class="stat-number-universal"><?= number_format($total_honorer) ?></div>
            <p class="stat-label-universal">Honorer</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
.col-md-2-4 { flex: 0 0 auto; width: 20%; }
@media (max-width: 768px) { .col-md-2-4 { width: 100%; margin-bottom: 15px; } }
</style>
<?php endif; ?>

<!-- ==================== SCRIPT BANNER (DESKTOP + MOBILE) ==================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Desktop slider
  const slides = document.querySelectorAll(".hero-slider-container .hero-slide");
  let currentDesktopIndex = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active', 'prev');
      if (i === index) slide.classList.add('active');
      if (i < index) slide.classList.add('prev');
    });
  }

  if (slides.length > 1) {
    setInterval(() => {
      currentDesktopIndex = (currentDesktopIndex + 1) % slides.length;
      showSlide(currentDesktopIndex);
    }, 6000);
  }

  // Mobile card auto slide
  const mobileSlider = document.getElementById('mobileSlider');
  const mobileCards = document.querySelectorAll('.mobile-banner-card');
  let currentMobileIndex = 0;

  function slideMobileNext() {
    if (!mobileSlider || mobileCards.length <= 1) return;
    currentMobileIndex = (currentMobileIndex + 1) % mobileCards.length;

    const cardWidth = mobileCards[0].offsetWidth;
    const gap = 15;
    mobileSlider.style.transform = `translateX(${-(cardWidth + gap) * currentMobileIndex}px)`;
  }

  function initMobile() {
    if (window.innerWidth <= 768 && mobileCards.length > 1) {
      currentMobileIndex = 0;
      if (mobileSlider) mobileSlider.style.transform = 'translateX(0px)';
      if (window.mobileInfografisInterval) clearInterval(window.mobileInfografisInterval);
      window.mobileInfografisInterval = setInterval(slideMobileNext, 5000);
    } else {
      if (window.mobileInfografisInterval) clearInterval(window.mobileInfografisInterval);
      window.mobileInfografisInterval = null;
      if (mobileSlider) mobileSlider.style.transform = 'translateX(0px)';
    }
  }

  initMobile();
  window.addEventListener('resize', initMobile);
});
</script>

<!-- LOAD CHART.JS HANYA SEKALI -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<!-- ==================== SCRIPT CHARTS ==================== -->
<script>
const isMobile = window.innerWidth <= 768;

// ===== ETNIS =====
<?php if (!empty($labels_etnis)): ?>
const labelsEtnis = <?= json_encode($labels_etnis); ?>;
const dataLEtnis = <?= json_encode($dataL_etnis); ?>;
const dataPEtnis = <?= json_encode($dataP_etnis); ?>;

if (labelsEtnis.length > 0) {
  const ctxEtnis = document.getElementById('etnisChart').getContext('2d');
  new Chart(ctxEtnis, {
    type: 'bar',
    data: {
      labels: labelsEtnis,
      datasets: [
        {
          label: 'Laki-laki',
          data: dataLEtnis,
          backgroundColor: 'rgba(59, 130, 246, 0.8)',
          borderColor: 'rgba(59, 130, 246, 1)',
          borderWidth: 2,
          borderRadius: isMobile ? 4 : 8
        },
        {
          label: 'Perempuan',
          data: dataPEtnis,
          backgroundColor: 'rgba(236, 72, 153, 0.8)',
          borderColor: 'rgba(236, 72, 153, 1)',
          borderWidth: 2,
          borderRadius: isMobile ? 4 : 8
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          labels: {
            padding: isMobile ? 10 : 20,
            font: { size: isMobile ? 11 : 14, weight: 'bold' }
          }
        }
      },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } }
      }
    }
  });
}
<?php endif; ?>

// ===== DISABILITAS =====
<?php if (!empty($labels_disabilitas)): ?>
const labelsDisabilitas = <?= json_encode($labels_disabilitas); ?>;
const lakiDisabilitas = <?= json_encode($laki_disabilitas); ?>;
const perempuanDisabilitas = <?= json_encode($perempuan_disabilitas); ?>;
const totalsDisabilitas = <?= json_encode($totals_disabilitas); ?>;

new Chart(document.getElementById('pieChartDisabilitas'), {
  type: 'doughnut',
  data: {
    labels: labelsDisabilitas,
    datasets: [{
      data: totalsDisabilitas,
      backgroundColor: ['#007bff','#dc3545','#ffc107','#28a745','#6f42c1','#20c997','#fd7e14','#17a2b8'],
      borderWidth: 3,
      borderColor: '#fff'
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      title: { display: true, text: 'Distribusi Total Jenis Disabilitas', font: { size: 18, weight: 'bold' } },
      legend: { position: 'bottom' }
    }
  }
});

new Chart(document.getElementById('barChartDisabilitas'), {
  type: 'bar',
  data: {
    labels: labelsDisabilitas,
    datasets: [
      {
        label: 'Laki-laki',
        data: lakiDisabilitas,
        backgroundColor: 'rgba(23, 162, 184, 0.8)',
        borderColor: 'rgba(23, 162, 184, 1)',
        borderWidth: 2
      },
      {
        label: 'Perempuan',
        data: perempuanDisabilitas,
        backgroundColor: 'rgba(220, 53, 69, 0.8)',
        borderColor: 'rgba(220, 53, 69, 1)',
        borderWidth: 2
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      title: { display: true, text: 'Jumlah Disabilitas per Jenis (Laki-laki vs Perempuan)' }
    },
    scales: { y: { beginAtZero: true } }
  }
});
<?php endif; ?>

// ===== PEKERJAAN =====
<?php if (!empty($labels_pekerjaan)): ?>
const labelsPekerjaan = <?= json_encode($labels_pekerjaan); ?>;
const dataPekerjaan = <?= json_encode($data_pekerjaan); ?>;
const backgroundColorsPekerjaan = ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40','#C9CBCF','#5AD3D1','#FF5733','#33FF57','#3357FF','#FF33F5','#F5FF33','#33FFF5','#FF8C33','#8C33FF'];

new Chart(document.getElementById('mataPencaharianChart'), {
  type: 'doughnut',
  data: {
    labels: labelsPekerjaan,
    datasets: [{
      data: dataPekerjaan,
      backgroundColor: backgroundColorsPekerjaan,
      borderColor: '#fff',
      borderWidth: 3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      title: { display: true, text: 'Distribusi Mata Pencaharian Penduduk', font: { size: 18, weight: 'bold' } },
      legend: { position: 'bottom' }
    }
  }
});

new Chart(document.getElementById('barChartPekerjaan'), {
  type: 'bar',
  data: {
    labels: labelsPekerjaan,
    datasets: [{
      label: 'Jumlah Penduduk',
      data: dataPekerjaan,
      backgroundColor: backgroundColorsPekerjaan.map(c => c + 'CC'),
      borderColor: backgroundColorsPekerjaan,
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    indexAxis: 'y',
    plugins: {
      title: { display: true, text: 'Jumlah Penduduk per Mata Pencaharian' },
      legend: { display: false }
    },
    scales: { x: { beginAtZero: true } }
  }
});
<?php endif; ?>

// ===== UMUR =====
<?php if (!empty($labelsUmur)): ?>
const labelsUmurJS = <?= json_encode($labelsUmur); ?>;
const dataLUJS = <?= json_encode($dataLU); ?>;
const dataPUJS = <?= json_encode($dataPU); ?>;

new Chart(document.getElementById('umurChart'), {
  type: 'bar',
  data: {
    labels: labelsUmurJS,
    datasets: [
      {
        label: 'Laki-laki',
        data: dataLUJS,
        backgroundColor: 'rgba(54, 162, 235, 0.85)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 2
      },
      {
        label: 'Perempuan',
        data: dataPUJS,
        backgroundColor: 'rgba(255, 99, 132, 0.85)',
        borderColor: 'rgba(255, 99, 132, 1)',
        borderWidth: 2
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Distribusi Umur Penduduk (Laki-laki vs Perempuan)' } },
    scales: { y: { beginAtZero: true } }
  }
});
<?php endif; ?>

// ===== AGAMA =====
<?php if (!empty($agama_labels)): ?>
const agamaLabels = <?= json_encode($agama_labels); ?>;
const lakiDataAgama = <?= json_encode($laki_data_agama); ?>;
const perempuanDataAgama = <?= json_encode($perempuan_data_agama); ?>;
const totalDataAgama = <?= json_encode($total_data_agama); ?>;

new Chart(document.getElementById('agamaPieChart'), {
  type: 'doughnut',
  data: {
    labels: agamaLabels,
    datasets: [{
      data: totalDataAgama,
      backgroundColor: [
        'rgba(255,99,132,0.85)','rgba(54,162,235,0.85)','rgba(255,206,86,0.85)',
        'rgba(75,192,192,0.85)','rgba(153,102,255,0.85)','rgba(255,159,64,0.85)'
      ],
      borderColor: '#fff',
      borderWidth: 3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Distribusi Pemeluk Agama' }, legend: { position: 'bottom' } }
  }
});

new Chart(document.getElementById('genderBarChart'), {
  type: 'bar',
  data: {
    labels: agamaLabels,
    datasets: [
      { label: 'Laki-laki', data: lakiDataAgama, backgroundColor: 'rgba(54,162,235,0.85)', borderColor: 'rgba(54,162,235,1)', borderWidth: 2 },
      { label: 'Perempuan', data: perempuanDataAgama, backgroundColor: 'rgba(255,99,132,0.85)', borderColor: 'rgba(255,99,132,1)', borderWidth: 2 }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Perbandingan Gender per Agama' } },
    scales: { y: { beginAtZero: true } }
  }
});
<?php endif; ?>

// ===== LEMBAGA PENDIDIKAN =====
<?php if (!empty($nama_sekolah)): ?>
const namaSekolah = <?= json_encode($nama_sekolah); ?>;
const jumlahMuridLembaga = <?= json_encode($jumlah_murid_lembaga); ?>;
const pnsData = <?= json_encode($pns_data); ?>;
const honorerData = <?= json_encode($honorer_data); ?>;
const swastaCount = <?= (int)$swasta_count ?>;
const pemerintahCount = <?= (int)$pemerintah_count ?>;

new Chart(document.getElementById('kepemilikanPieChart'), {
  type: 'doughnut',
  data: {
    labels: ['Swasta', 'Pemerintah'],
    datasets: [{
      data: [swastaCount, pemerintahCount],
      backgroundColor: ['rgba(255,99,132,0.85)','rgba(54,162,235,0.85)'],
      borderColor: '#fff',
      borderWidth: 3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Kepemilikan Lembaga Pendidikan' }, legend: { position: 'bottom' } }
  }
});

new Chart(document.getElementById('pengajarBarChart'), {
  type: 'bar',
  data: {
    labels: namaSekolah,
    datasets: [
      { label: 'PNS', data: pnsData, backgroundColor: 'rgba(255,159,64,0.85)', borderWidth: 2 },
      { label: 'Honorer', data: honorerData, backgroundColor: 'rgba(255,99,132,0.85)', borderWidth: 2 }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Tenaga Pengajar per Sekolah' } },
    scales: { y: { beginAtZero: true } }
  }
});

new Chart(document.getElementById('muridBarChart'), {
  type: 'bar',
  data: {
    labels: namaSekolah,
    datasets: [{ label: 'Jumlah Murid', data: jumlahMuridLembaga, backgroundColor: 'rgba(75,192,192,0.85)', borderWidth: 2 }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { title: { display: true, text: 'Jumlah Murid per Sekolah' }, legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
<?php endif; ?>
</script>

<!-- Bootstrap JS (kalau header belum include) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
