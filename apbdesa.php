<?php
session_start();
include('config/db.php');
include('header.php');

// ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);

// Ambil daftar tahun
$tahun_list = [];
$tahun_result = mysqli_query($conn, "SELECT DISTINCT tahun FROM apbdesa ORDER BY tahun DESC");
while ($row = mysqli_fetch_assoc($tahun_result)) {
    $tahun_list[] = $row['tahun'];
}
$selected_tahun = $_GET['tahun'] ?? ($tahun_list[0] ?? date('Y'));

// Ambil data APBDesa tahun tertentu
$data_result = mysqli_query($conn, "SELECT * FROM apbdesa WHERE tahun = '" . mysqli_real_escape_string($conn, $selected_tahun) . "'");
?>

<style>
/* ===== HERO SECTION - FULL WIDTH BANNER (DESKTOP) ===== */
#hero {
  position: relative;
  width: 100%;
  background: #f8f9fa;
  overflow: hidden;
}

/* Desktop: Full width slideshow */
.hero-slider-container {
  position: relative;
  width: 100%;
  height: 600px;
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

/* Matikan overlay gelap */
.hero-slide::before { display: none !important; }

/* Mobile: Horizontal scrollable cards */
.mobile-banner-scroll { display: none; }

/* ===== RESPONSIVE - MOBILE ===== */
@media (max-width: 768px) {
  .hero-slider-container { display: none !important; }

  #hero { padding: 15px 0; }

  .mobile-banner-scroll {
    display: block;
    width: 100%;
    overflow: hidden;
    position: relative;
    padding: 0 15px;
  }

  .mobile-banner-wrapper {
    display: flex;
    transition: transform 0.8s ease-in-out;
    gap: 15px;
  }

  .mobile-banner-card {
    flex: 0 0 calc(100% - 0px);
    min-width: calc(100% - 0px);
    height: 250px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    background-size: cover;
    background-position: center;
    position: relative;
  }

  .mobile-banner-card::before { display: none !important; }
}

@media (max-width: 480px) {
  .mobile-banner-card { height: 220px; }
}

/* ========== CLEAN WHITE SECTION ========== */
.apbdesa-section {
  background: #ffffff;
  padding: 60px 0;
  margin-top: -50px;
  position: relative;
}
/* ===== RAPIN UNTUK MOBILE: hilangkan gap putih & card kebesaran ===== */
@media (max-width: 768px) {

  /* Hero jangan pakai padding atas-bawah agar tidak ada ruang kosong */
  #hero {
    padding: 0 !important;
  }

  /* Section APBDesa jangan pakai margin-top negatif di mobile */
  .apbdesa-section {
    margin-top: 0 !important;
    padding: 25px 0 50px !important;
  }

  /* Biar card total lebih pas di layar hp */
  .summary-card-total {
    padding: 22px 18px !important;
    border-radius: 16px !important;
    margin-bottom: 22px !important;
  }

  .card-icon-total {
    width: 56px !important;
    height: 56px !important;
    margin-bottom: 12px !important;
  }

  .card-icon-total i {
    font-size: 1.5rem !important;
  }

  .summary-card-total h5 {
    font-size: 1.05rem !important;
    margin-bottom: 10px !important;
    line-height: 1.3;
  }

  .summary-card-total .amount {
    font-size: 1.6rem !important;
  }

  /* Jarak filter tahun biar ga terlalu jauh */
  .year-filter-section {
    margin: 15px 0 25px 0 !important;
  }
}


/* Card Total Keseluruhan */
.summary-card-total {
  background: white;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  position: relative;
  overflow: visible;
  margin-bottom: 40px;
  transition: all 0.3s ease;
  border: 3px solid #14b359ff;
}

.summary-card-total:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
}

.card-icon-total {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  background: linear-gradient(135deg, #14b359ff 0%, #bfd11fff 100%);
  box-shadow: 0 8px 25px rgba(102, 234, 128, 0.3);
}

.card-icon-total i {
  font-size: 2rem;
  color: white;
}

.summary-card-total h5 {
  font-size: 1.3rem;
  font-weight: 700;
  color: #14b359ff ;
  margin-bottom: 15px;
  text-align: center;
}

.summary-card-total .amount {
  font-size: 2.2rem;
  font-weight: 800;
  background: linear-gradient(135deg, #14b359ff 0%, #14b359ff 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-align: center;
  margin: 0;
}

/* Year Filter Modern */
.year-filter-section {
  text-align: center;
  margin: 30px 0 50px 0;
}

.year-filter-section label {
  font-size: 1.1rem;
  font-weight: 600;
  color: #495057;
  margin-right: 15px;
}

.year-filter-section select {
  padding: 12px 30px;
  border-radius: 50px;
  border: 2px solid #667eea;
  font-size: 1rem;
  font-weight: 600;
  background: white;
  color: #0d1c60ff;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}

.year-filter-section select:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
  background: #252938ff;
  color: white;
}

/* ========== DETAIL CARDS (PANJANG, KIRI-KANAN) ========== */
.detail-card {
  background: white;
  border-radius: 15px;
  padding: 30px 40px;
  margin-bottom: 25px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
  position: relative;
  overflow: visible;
  transition: all 0.3s ease;
  min-height: 380px;
  display: flex;
  flex-direction: column;
}

.detail-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}

.detail-card.pendapatan { border: 3px solid #3498db; }
.detail-card.belanja { border: 3px solid #2ecc71; }

.detail-card-header {
  text-align: center;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 2px solid #f0f0f0;
}

.detail-card-header .icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 15px;
  font-size: 1.8rem;
  color: white;
}

.detail-card.pendapatan .icon {
  background: linear-gradient(135deg, #3498db, #2ecc71);
  box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
}

.detail-card.belanja .icon {
  background: linear-gradient(135deg, #2ecc71, #3498db);
  box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
}

.detail-card-header h6 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2c3e50;
  margin: 0;
}

.detail-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 25px;
  margin-bottom: 12px;
  background: #f8f9fa;
  border-radius: 10px;
  transition: all 0.3s ease;
}

.detail-item:hover {
  background: #e9ecef;
  transform: translateX(5px);
}

.detail-item span:first-child {
  font-weight: 600;
  color: #495057;
  font-size: 1rem;
}

.detail-item span:last-child {
  font-weight: 700;
  color: #2c3e50;
  font-size: 1.05rem;
}

.detail-item.total-row {
  background: linear-gradient(135deg, #e8f4f8, #d4edda);
  border-left: 4px solid;
  margin-top: 15px;
}

.detail-card.pendapatan .total-row { border-left-color: #3498db; }
.detail-card.belanja .total-row { border-left-color: #2ecc71; }

.detail-item.total-row span {
  font-weight: 800;
  font-size: 1.1rem;
}

.detail-card.pendapatan .total-row span { color: #1a5490; }
.detail-card.belanja .total-row span { color: #1e7e34; }

/* Download Button */
.download-section {
  text-align: center;
  margin: 40px 0;
}

.btn-download {
  display: inline-block;
  padding: 15px 40px;
  background: linear-gradient(135deg, #12925bff 0%, #12925bff 100%);
  color: white;
  border-radius: 50px;
  font-weight: 700;
  font-size: 1.1rem;
  text-decoration: none;
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
  transition: all 0.3s ease;
}

.btn-download:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
  color: white;
}

/* ========== CHART SECTION (ATAS-BAWAH) ========== */
.chart-section {
  background: #f8f9fa;
  padding: 70px 0;
  margin-top: 40px;
}

.chart-title {
  text-align: center;
  margin-bottom: 60px;
}

.chart-title h5 {
  font-size: 2.2rem;
  font-weight: 800;
  color: #2c3e50;
  margin-bottom: 15px;
}

.chart-title p {
  color: #6c757d;
  font-size: 1.1rem;
}

.chart-card {
  background: white;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  position: relative;
  overflow: visible;
  margin-bottom: 40px;
  transition: all 0.3s ease;
  border: 3px solid #3498db;
}

.chart-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
}

.chart-header {
  text-align: center;
  margin-bottom: 35px;
  padding-bottom: 20px;
  border-bottom: 2px solid #f0f0f0;
}

.chart-header h6 {
  font-size: 1.4rem;
  font-weight: 700;
  color: #2c3e50;
  margin: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.chart-header i {
  font-size: 1.6rem;
  color: #667eea;
}

.chart-container {
  position: relative;
  height: 400px;
}

/* Alert Modern */
.alert-modern {
  background: white;
  border: 3px solid #667eea;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
  text-align: center;
  color: #495057;
  font-size: 1.1rem;
}

.alert-modern i {
  font-size: 3rem;
  color: #667eea;
  margin-bottom: 15px;
  display: block;
}

@media (max-width: 768px) {
  .summary-card-total .amount { font-size: 1.5rem; }
  .chart-container { height: 300px; }
  .detail-item { flex-direction: column; text-align: center; gap: 10px; }
}
</style>

<!-- HERO - BANNER BARU -->
<section id="hero">

  <!-- Desktop: Full Width Slideshow -->
  <div class="hero-slider-container">
    <?php
    if (!empty($banners)) {
      $first = true;
      foreach ($banners as $banner) {
        $banner_url = htmlspecialchars($banner['banner_path']);
    ?>
      <div class="hero-slide <?= $first ? 'active' : '' ?>"
           style="background-image: url('<?= $banner_url; ?>');">
      </div>
    <?php
        $first = false;
      }
    } else {
    ?>
      <div class="hero-slide active" style="background-image: url('assets/img/banner/default.jpg');"></div>
    <?php } ?>
  </div>

  <!-- Mobile: Auto Slide Cards -->
  <div class="mobile-banner-scroll">
    <div class="mobile-banner-wrapper" id="mobileSlider">
      <?php
      if (!empty($banners)) {
        foreach ($banners as $banner) {
          $banner_url = htmlspecialchars($banner['banner_path']);
      ?>
        <div class="mobile-banner-card"
             style="background-image: url('<?= $banner_url; ?>');">
        </div>
      <?php
        }
      } else {
      ?>
        <div class="mobile-banner-card" style="background-image: url('assets/img/banner/default.jpg');"></div>
      <?php } ?>
    </div>
  </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // ===== DESKTOP SLIDE EFFECT =====
  const slides = document.querySelectorAll(".hero-slide");
  let currentDesktopIndex = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active', 'prev');
      if (i === index) slide.classList.add('active');
      else if (i < index) slide.classList.add('prev');
    });
  }

  function nextDesktopSlide() {
    if (slides.length <= 1) return;
    currentDesktopIndex = (currentDesktopIndex + 1) % slides.length;
    showSlide(currentDesktopIndex);
  }

  if (slides.length > 1) setInterval(nextDesktopSlide, 6000);

  // ===== MOBILE AUTO SLIDE EFFECT =====
  const mobileSlider = document.getElementById('mobileSlider');
  const mobileCards = document.querySelectorAll('.mobile-banner-card');
  let currentMobileIndex = 0;

  function slideMobileNext() {
    if (!mobileSlider) return;
    if (mobileCards.length <= 1) return;

    currentMobileIndex = (currentMobileIndex + 1) % mobileCards.length;

    const cardWidth = mobileCards[0].offsetWidth;
    const gap = 15;
    const offset = -(cardWidth + gap) * currentMobileIndex;

    mobileSlider.style.transform = `translateX(${offset}px)`;
  }

  function initMobileSlider() {
    if (!mobileSlider) return;

    if (window.innerWidth <= 768 && mobileCards.length > 1) {
      currentMobileIndex = 0;
      mobileSlider.style.transform = 'translateX(0px)';

      if (window.mobileSliderInterval) clearInterval(window.mobileSliderInterval);
      window.mobileSliderInterval = setInterval(slideMobileNext, 5000);
    } else {
      if (window.mobileSliderInterval) {
        clearInterval(window.mobileSliderInterval);
        window.mobileSliderInterval = null;
      }
    }
  }

  initMobileSlider();
  window.addEventListener('resize', initMobileSlider);
});
</script>

<!-- SUMMARY SECTION -->
<?php
$all = mysqli_query($conn, "SELECT SUM(total_pendapatan) AS total FROM apbdesa");
$total_semua = mysqli_fetch_assoc($all)['total'] ?? 0;
?>

<section class="apbdesa-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="summary-card-total">
          <div class="card-icon-total">
            <i class="bi bi-wallet2"></i>
          </div>
          <h5>Total Seluruh Pendapatan APBDesa (Semua Tahun)</h5>
          <p class="amount">Rp <?= number_format($total_semua, 0, ',', '.') ?></p>
        </div>
      </div>
    </div>

    <div class="year-filter-section">
      <form method="get" id="tahunForm" class="d-inline-block">
        <label for="tahunSelect"><i class="bi bi-calendar3"></i> Pilih Tahun:</label>
        <select name="tahun" id="tahunSelect" onchange="document.getElementById('tahunForm').submit()">
          <?php foreach ($tahun_list as $tahun): ?>
            <option value="<?= $tahun ?>" <?= $tahun == $selected_tahun ? 'selected' : '' ?>><?= $tahun ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <?php if ($data_result && mysqli_num_rows($data_result) > 0): ?>
      <?php $row = mysqli_fetch_assoc($data_result); ?>

      <div class="row">
        <div class="col-lg-6 mb-4">
          <div class="detail-card pendapatan">
            <div class="detail-card-header">
              <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
              <h6>Pendapatan</h6>
            </div>
            <div class="detail-item">
              <span>Pendapatan</span>
              <span>Rp <?= number_format($row['pendapatan'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-item">
              <span>Pembiayaan / SILPA</span>
              <span>Rp <?= number_format($row['pembiayaan'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-item total-row">
              <span>Total Pendapatan</span>
              <span>Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?></span>
            </div>
          </div>
        </div>

        <div class="col-lg-6 mb-4">
          <div class="detail-card belanja">
            <div class="detail-card-header">
              <div class="icon"><i class="bi bi-cash-stack"></i></div>
              <h6>Belanja</h6>
            </div>
            <div class="detail-item">
              <span>Dana Desa</span>
              <span>Rp <?= number_format($row['dana_desa'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-item">
              <span>Alokasi Dana Desa</span>
              <span>Rp <?= number_format($row['alokasi_dana_desa'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-item">
              <span>BHPRD</span>
              <span>Rp <?= number_format($row['bhprd'], 0, ',', '.') ?></span>
            </div>
            <div class="detail-item total-row">
              <span>Total Belanja</span>
              <span>Rp <?= number_format($row['total_belanja'], 0, ',', '.') ?></span>
            </div>
          </div>
        </div>
      </div>

      <?php if (!empty($row['lampiran'])): ?>
        <div class="download-section">
          <a href="uploads/apbdesa/<?= htmlspecialchars($row['lampiran']) ?>" target="_blank" class="btn-download">
            <i class="bi bi-download"></i> Download Lampiran APBDesa
          </a>
        </div>
      <?php endif; ?>

    <?php else: ?>
      <div class="alert-modern">
        <i class="bi bi-info-circle"></i>
        <strong>Data APBDesa untuk tahun <?= htmlspecialchars($selected_tahun) ?> tidak tersedia.</strong>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- CHART SECTION (ATAS-BAWAH) -->
<?php
$pie = mysqli_query($conn, "SELECT SUM(total_pendapatan) AS pendapatan, SUM(total_belanja) AS belanja FROM apbdesa WHERE tahun = '" . mysqli_real_escape_string($conn, $selected_tahun) . "'");
$pieData = mysqli_fetch_assoc($pie);
$piePendapatan = $pieData['pendapatan'] ?? 0;
$pieBelanja = $pieData['belanja'] ?? 0;

$grafik = mysqli_query($conn, "SELECT tahun, SUM(total_pendapatan) AS total_pendapatan, SUM(total_belanja) AS total_belanja FROM apbdesa GROUP BY tahun ORDER BY tahun ASC");
$tahun_arr = $pendapatan_arr = $belanja_arr = [];
while ($g = mysqli_fetch_assoc($grafik)) {
    $tahun_arr[] = $g['tahun'];
    $pendapatan_arr[] = (int)$g['total_pendapatan'];
    $belanja_arr[] = (int)$g['total_belanja'];
}
?>

<section class="chart-section">
  <div class="container">
    <div class="chart-title">
      <h5><i class="bi bi-bar-chart-fill"></i> Visualisasi Data APBDesa</h5>
      <p>Grafik Anggaran Pendapatan dan Belanja Desa Tahun <?= htmlspecialchars($selected_tahun) ?></p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8 mb-5">
        <div class="chart-card">
          <div class="chart-header">
            <h6><i class="bi bi-pie-chart"></i> Perbandingan Pendapatan vs Belanja</h6>
          </div>
          <div class="chart-container">
            <canvas id="apbdesaPieChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="chart-card">
          <div class="chart-header">
            <h6><i class="bi bi-bar-chart-line"></i> Tren APBDesa Per Tahun</h6>
          </div>
          <div class="chart-container">
            <canvas id="chartBar"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script>
Chart.register(ChartDataLabels);

const colors = {
  pendapatan: { main: '#3498db' },
  belanja: { main: '#2ecc71' }
};

// Pie Chart
const pieCtx = document.getElementById('apbdesaPieChart').getContext('2d');
const totalPendapatan = <?= (float)$piePendapatan ?>;
const totalBelanja = <?= (float)$pieBelanja ?>;
const total = totalPendapatan + totalBelanja;
const persenPendapatan = total ? ((totalPendapatan / total) * 100).toFixed(1) : 0;
const persenBelanja = total ? ((totalBelanja / total) * 100).toFixed(1) : 0;

let chartData, chartLabels, chartColors;
if (totalBelanja >= totalPendapatan) {
  chartData = [totalBelanja, totalPendapatan];
  chartLabels = ['Belanja (' + persenBelanja + '%)', 'Pendapatan (' + persenPendapatan + '%)'];
  chartColors = [colors.belanja.main, colors.pendapatan.main];
} else {
  chartData = [totalPendapatan, totalBelanja];
  chartLabels = ['Pendapatan (' + persenPendapatan + '%)', 'Belanja (' + persenBelanja + '%)'];
  chartColors = [colors.pendapatan.main, colors.belanja.main];
}

new Chart(pieCtx, {
  type: 'pie',
  data: {
    labels: chartLabels,
    datasets: [{
      data: chartData,
      backgroundColor: chartColors,
      borderColor: '#ffffff',
      borderWidth: 4,
      hoverOffset: 20
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'bottom',
        labels: { padding: 25, font: { size: 15, weight: '700' }, usePointStyle: true }
      },
      datalabels: { display: false }
    }
  }
});

// Bar Chart
const barCtx = document.getElementById('chartBar').getContext('2d');
new Chart(barCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($tahun_arr) ?>,
    datasets: [
      { label: 'Pendapatan', data: <?= json_encode($pendapatan_arr) ?>, backgroundColor: 'rgba(52, 152, 219, 0.75)', borderColor: '#3498db', borderWidth: 2, borderRadius: 12 },
      { label: 'Belanja', data: <?= json_encode($belanja_arr) ?>, backgroundColor: 'rgba(46, 204, 113, 0.75)', borderColor: '#2ecc71', borderWidth: 2, borderRadius: 12 }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom' },
      datalabels: { display: false }
    },
    scales: {
      y: { beginAtZero: true },
      x: { grid: { display: false } }
    }
  }
});
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<?php include 'footer.php'; ?>
