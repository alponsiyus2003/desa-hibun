<?php
session_start();
include('config/db.php');

// ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);

// Ambil data peta yang aktif
$query_peta = mysqli_query($conn, "SELECT * FROM listing_peta WHERE status='aktif' ORDER BY dibuat_pada DESC LIMIT 1");
$peta = mysqli_fetch_assoc($query_peta);

// Ambil semua listing peta aktif untuk count
$query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM listing_peta WHERE status='aktif'");
$peta_count = mysqli_fetch_assoc($query_count);
?>

<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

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

.hero-slide.active {
  left: 0;
}

.hero-slide.prev {
  left: -100%;
}

/* Overlay gradient */
.hero-slide::before {
  display: none;
}


/* Mobile: Horizontal scrollable cards */
.mobile-banner-scroll {
  display: none;
}

/* ===== RESPONSIVE - MOBILE ===== */
@media (max-width: 768px) {
  /* Sembunyikan slideshow desktop */
  .hero-slider-container {
    display: none !important;
  }

  #hero {
    padding: 15px 0;
  }

  /* Container untuk cards mobile */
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

 .mobile-banner-card::before {
  display: none;
  }
}

@media (max-width: 480px) {
  .mobile-banner-card {
    height: 220px;
  }
}

/* ==================== AKHIR CSS BANNER ==================== */

/* JUDUL PETA DENGAN STYLE HIJAU DAN UNDERLINE ANIMASI */
.peta-title-custom {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
  margin-top: 2rem;
}

.peta-title-custom h2 {
  display: inline-block;
  position: relative;
  font-weight: bold;
  padding-bottom: 15px;
  margin-bottom: 0;
  font-size: 2.5rem;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.peta-title-custom h2::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80%;
  height: 4px;
  background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
  border-radius: 2px;
  animation: underlineMove 2s ease-in-out infinite;
}

@keyframes underlineMove {
  0%, 100% { width: 80%; }
  50% { width: 60%; }
}

.peta-title-custom .lead {
  color: #6c757d;
  font-weight: 400;
  margin-top: 15px;
}

/* Style untuk konten peta */
.peta-container {
  background: #f5f5f5;
  padding: 50px 0;
}

.peta-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  margin-bottom: 30px;
  border: none;
  transition: all 0.4s ease;
  transform-style: preserve-3d;
}

.peta-card:hover {
  transform: translateY(-10px) rotateX(2deg) rotateY(2deg);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.peta-header { display: none; }

.peta-map-wrapper {
  position: relative;
  width: 100%;
  height: 450px;
  background: #e9ecef;
}

.peta-map-wrapper iframe {
  width: 100%;
  height: 100%;
  border: 0;
}

.peta-info { padding: 25px; }

.peta-info h6 {
  color: #089c6fff;
  font-weight: 600;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.peta-info p {
  color: #000000ff;
  line-height: 1.8;
  margin-bottom: 10px;
}

.stats-row {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.stat-box {
  flex: 1;
  min-width: 250px;
  background: #ffffff;
  border-radius: 14px;
  padding: 35px 25px;
  text-align: center;
  position: relative;
  transition: all 0.35s ease;
  transform-style: preserve-3d;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  border: 4px solid transparent;
  background-clip: padding-box;
}

.stat-box.blue { border-color: rgba(102, 126, 234, 0.8); }
.stat-box.purple { border-color: rgba(160, 211, 20, 0.8); }
.stat-box.cyan { border-color: rgba(79, 172, 254, 0.9); }

.stat-box:hover {
  transform: translateY(-12px) rotateX(4deg) rotateY(4deg);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.stat-icon {
  font-size: 4rem;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}

.stat-box.blue .stat-icon { color: #667eea; }
.stat-box.purple .stat-icon { color: #1a80dfec; }
.stat-box.cyan .stat-icon { color: #4facfe; }

.stat-box:hover .stat-icon { transform: translateZ(20px); }

.stat-box h3 {
  font-size: 2.8rem;
  font-weight: 700;
  color: #089c6fff;
}

.stat-box p {
  font-size: 1.1rem;
  color: #6c757d;
  margin: 0;
}

.empty-state {
  text-align: center;
  padding: 80px 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.empty-state i {
  font-size: 5rem;
  color: #ddd;
  margin-bottom: 20px;
}

.empty-state h4 { color: #666; margin-bottom: 10px; }
.empty-state p { color: #999; }

@media (max-width: 768px) {
  .peta-map-wrapper { height: 350px; }
  .stats-row { flex-direction: column; }
  .stat-box { min-width: 100%; }
  .peta-title-custom h2 { font-size: 2rem; }
}
</style>

<!-- Hero Section - BANNER -->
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

      if (i === index) {
        slide.classList.add('active');
      } else if (i < index) {
        slide.classList.add('prev');
      }
    });
  }

  function nextDesktopSlide() {
    currentDesktopIndex = (currentDesktopIndex + 1) % slides.length;
    showSlide(currentDesktopIndex);
  }

  if (slides.length > 1) {
    setInterval(nextDesktopSlide, 6000);
  }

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

    // kalau mobile aktif dan banner > 1, jalanin auto slide
    if (window.innerWidth <= 768 && mobileCards.length > 1) {
      currentMobileIndex = 0;
      mobileSlider.style.transform = 'translateX(0px)';

      if (window.mobileSliderInterval) {
        clearInterval(window.mobileSliderInterval);
      }
      window.mobileSliderInterval = setInterval(slideMobileNext, 5000);
    } else {
      // kalau bukan mode mobile, stop interval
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

<main class="peta-container">
  <div class="container">
    <div class="peta-title-custom" data-aos="fade-up">
      <h2>Peta Desa Pancaroba</h2>
      <p class="lead">Lokasi geografis dan batas wilayah Desa Pancaroba</p>
    </div>

    <?php if ($peta): ?>
      <div class="peta-card" data-aos="zoom-in">
        <div class="peta-map-wrapper">
          <iframe
            src="<?= htmlspecialchars($peta['link_peta']); ?>"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
        <div class="peta-info">
          <h6>
            <i class="fas fa-info-circle"></i>
            Keterangan Letak Geografis
          </h6>
          <p><?= nl2br(htmlspecialchars($peta['keterangan'])); ?></p>
        </div>
      </div>

      <div class="stats-row">
        <div class="stat-box blue" data-aos="fade-up" data-aos-delay="100">
          <div class="stat-icon"><i class="fas fa-map"></i></div>
          <h3><?= (int)$peta_count['total']; ?></h3>
          <p>Peta Tersedia</p>
        </div>

        <div class="stat-box purple" data-aos="fade-up" data-aos-delay="200">
          <div class="stat-icon"><i class="fas fa-globe"></i></div>
          <h3>100%</h3>
          <p>Interaktif</p>
        </div>

        <div class="stat-box cyan" data-aos="fade-up" data-aos-delay="300">
          <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
          <h3>Real-time</h3>
          <p>Data Terkini</p>
        </div>
      </div>

    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-map-marked-alt"></i>
        <h4>Belum Ada Peta Tersedia</h4>
        <p>Peta desa belum ditambahkan oleh administrator</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<style>
.pengaduan-widget {
  position: fixed;
  bottom: 25px;
  right: 25px;
  z-index: 9999;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
}

.pengaduan-widget:hover {
  background-color: #c82333;
}
</style>

<!-- AOS Library -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
AOS.init({
  duration: 800,
  easing: 'ease-in-out',
  once: true,
  offset: 100
});
</script>

<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
