<?php
session_start();
include('config/db.php');

// ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);
?>

<?php include 'header.php'; ?>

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

/* ===== STYLING KONTEN ===== */
.profile-section {
  background: #f8f9fa;
  padding: 60px 0;
}

.section-title {
  text-align: center;
  margin-bottom: 50px;
  position: relative;
}

.section-title h2 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 10px;
  text-align: center;
}

.section-title p {
  color: #7f8c8d;
  font-size: 1.1rem;
  text-align: center;
  margin-bottom: 20px;
}

.section-title::after {
  content: '';
  display: block;
  width: 80px;
  height: 3px;
  background: linear-gradient(90deg, #3498db, #2ecc71);
  margin: 20px auto 0;
  border-radius: 3px;
  animation: lineExpand 2s ease-in-out infinite;
}

@keyframes lineExpand {
  0%, 100% { width: 80px; }
  50% { width: 150px; }
}

.info-box {
  background: white;
  border: 2px solid #3498db;
  border-radius: 10px;
  padding: 30px;
  margin-bottom: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-box h5 {
  color: #2980b9;
  font-weight: 700;
  margin-bottom: 20px;
  font-size: 1.3rem;
  display: flex;
  align-items: center;
}

.info-box h5 i {
  margin-right: 10px;
  font-size: 1.5rem;
}

.info-box p {
  text-align: justify;
  line-height: 1.8;
  color: #34495e;
}

/* Visi Misi Cards */
.visi-misi-container {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}

.visi-card, .misi-card {
  flex: 1;
  background: white;
  border-radius: 10px;
  padding: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  text-align: center;
}

.visi-card { border: 2px solid #3498db; }
.misi-card { border: 2px solid #27ae60; }

.visi-card h5, .misi-card h5 {
  font-weight: 700;
  margin-bottom: 20px;
  font-size: 1.3rem;
}

.visi-card h5 { color: #2980b9; }
.misi-card h5 { color: #27ae60; }

.visi-card .icon, .misi-card .icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 1.8rem;
  color: white;
}

.visi-card .icon { background: #3498db; }
.misi-card .icon { background: #27ae60; }

.misi-card ul {
  text-align: left;
  padding-left: 20px;
}

.misi-card ul li {
  margin-bottom: 10px;
  line-height: 1.6;
  color: #34495e;
}

/* Gallery Section */
.gallery-section {
  background: white;
  padding: 60px 0;
}

.gallery-section h3 {
  text-align: center;
  font-size: 2rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 40px;
}

/* ====== FIX GRID GALERI: MOBILE 2 KOLOM (KIRI-KANAN) ====== */
.gallery-grid {
  display: grid;
  gap: 18px;
  grid-template-columns: repeat(3, 1fr); /* desktop default */
}

/* tablet: 2 kolom */
@media (max-width: 992px) {
  .gallery-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
  }
}

/* HP: tetap 2 kolom */
@media (max-width: 576px) {
  .gallery-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
}

/* Item galeri: tidak boleh navigasi ke mana-mana */
.gallery-item {
  position: relative;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.10);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
  cursor: pointer;
  user-select: none;
}

.gallery-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.gallery-item:active {
  transform: scale(0.98);
}

/* efek “gloss” tipis */
.gallery-item::after {
  content: '';
  position: absolute;
  top: -40%;
  left: -60%;
  width: 60%;
  height: 200%;
  transform: rotate(25deg);
  background: rgba(255,255,255,0.18);
  opacity: 0;
  transition: opacity 0.25s ease, left 0.35s ease;
  pointer-events: none;
}

.gallery-item:hover::after {
  opacity: 1;
  left: 120%;
}

/* ====== FIX FOTO GALERI AGAR LEBIH TAJAM (kurangi blur karena transform) ====== */
.gallery-item img {
  width: 100%;
  height: 250px;
  object-fit: cover;
  display: block;

  transform: translateZ(0);
  backface-visibility: hidden;
  -webkit-transform: translateZ(0);
  image-rendering: auto;

  transition: transform 0.25s ease;
  pointer-events: none;
}

/* zoom kecil saja supaya tidak blur */
.gallery-item:hover img {
  transform: translateZ(0) scale(1.02);
}

/* tinggi gambar di HP biar grid 2 kolom enak */
@media (max-width: 576px) {
  .gallery-item img {
    height: 160px;
  }
}

/* Responsive (lainnya) */
@media (max-width: 768px) {
  .visi-misi-container { flex-direction: column; }
  .section-title h2 { font-size: 2rem; }
  .info-box { padding: 20px; }
  .visi-card, .misi-card { padding: 20px; }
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

  // ===== PENTING: Matikan aksi klik galeri (tidak navigasi, tidak scroll) =====
  document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
    });
  });
});
</script>

<!-- ===== KONTEN PROFIL DESA ===== -->
<section class="profile-section">
  <div class="container">
    <?php
    $query_profil = "SELECT * FROM profil_desa ORDER BY dibuat_pada DESC LIMIT 1";
    $result_profil = mysqli_query($conn, $query_profil);

    $galeri_kegiatan = [];
    if ($result_profil && mysqli_num_rows($result_profil) > 0) {
      $profil = mysqli_fetch_assoc($result_profil);
      $galeri_kegiatan = $profil['galeri_kegiatan'] ? json_decode($profil['galeri_kegiatan'], true) : [];
    ?>
      <div class="section-title">
        <h2><?= strtoupper(htmlspecialchars($profil['judul'])); ?></h2>
        <p>Informasi umum dan sejarah singkat Desa Pancaroba</p>
      </div>

      <div class="info-box">
        <h5><i class="bi bi-book"></i> Sejarah Desa</h5>
        <p><?= nl2br(htmlspecialchars($profil['sejarah_desa'])); ?></p>
      </div>

      <div class="visi-misi-container">
        <div class="visi-card">
          <div class="icon"><i class="bi bi-eye"></i></div>
          <h5>Visi</h5>
          <p><?= nl2br(htmlspecialchars($profil['visi'])); ?></p>
        </div>

        <div class="misi-card">
          <div class="icon"><i class="bi bi-list-check"></i></div>
          <h5>Misi</h5>
          <?php $misi_list = explode("\n", $profil['misi']); ?>
          <ul>
            <?php foreach ($misi_list as $misi_item) {
              $misi_item = trim($misi_item);
              if (!empty($misi_item)) {
                $misi_item = ltrim($misi_item, '•-* ');
            ?>
              <li><?= htmlspecialchars($misi_item); ?></li>
            <?php } } ?>
          </ul>
        </div>
      </div>
    <?php } else { ?>
      <div class="section-title">
        <h2>Tentang Desa Pancaroba</h2>
        <p>Informasi umum dan sejarah singkat Desa Pancaroba</p>
      </div>

      <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> Data profil desa belum tersedia. Silakan hubungi administrator.
      </div>
    <?php } ?>
  </div>
</section>

<!-- Section Galeri -->
<section class="gallery-section">
  <div class="container">
    <h3><i class="bi bi-images"></i> Galeri Kegiatan Desa</h3>

    <?php if (!empty($galeri_kegiatan) && is_array($galeri_kegiatan)) { ?>
      <div class="gallery-grid">
        <?php foreach ($galeri_kegiatan as $foto) { ?>
          <div class="gallery-item" role="button" aria-label="Foto galeri (non-klik)">
            <img
              src="uploads/galeri/<?= htmlspecialchars($foto); ?>"
              alt="Galeri Kegiatan Desa"
              loading="lazy"
              decoding="async"
            >
          </div>
        <?php } ?>
      </div>
    <?php } else { ?>
      <div class="alert alert-info text-center">
        <i class="bi bi-images"></i> Galeri kegiatan desa belum tersedia.
      </div>
    <?php } ?>
  </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
