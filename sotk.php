<?php
session_start();

if (!empty($_SESSION['flash_message'])) {
  echo "<script>alert('" . addslashes($_SESSION['flash_message']) . "');</script>";
  unset($_SESSION['flash_message']);
}

include('config/db.php');

// ==================== AMBIL BANNER DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);
?>

<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
/* ==================== BANNER BARU (SAMA SEPERTI LISTING/PROFILE) ==================== */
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

/* Overlay gradient (DIMATIKAN BIAR TIDAK GELAP) */
.hero-slide::before {
  display: none !important;
}

/* Mobile: Card slider */
.mobile-banner-scroll { display: none; }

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

  /* Overlay mobile (DIMATIKAN BIAR TIDAK GELAP) */
  .mobile-banner-card::before {
    display: none !important;
  }
}

@media (max-width: 480px) {
  .mobile-banner-card { height: 220px; }
}

/* ==================== CSS HALAMAN SOTK ==================== */
/* Judul dengan Garis Bawah di Tengah - WARNA HIJAU */
.sotk-page-title {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
}

.sotk-page-title h2,
.sotk-page-title h3 {
  display: inline-block;
  position: relative;
  font-weight: bold;
  padding-bottom: 15px;
  margin-bottom: 0;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.sotk-page-title h2::after,
.sotk-page-title h3::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80%;
  height: 3px;
  background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
  border-radius: 2px;
  animation: underlineMove 2s ease-in-out infinite;
}

@keyframes underlineMove {
  0%, 100% { width: 80%; }
  50% { width: 60%; }
}

/* Card Anggota */
.member-card {
  transition: all 0.3s ease;
  cursor: pointer;
  position: relative;
  border: none;
  overflow: hidden;
  border-radius: 16px; /* sedikit lebih smooth */
}

.member-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 15px 40px rgba(0,0,0,0.2) !important;
}

.member-card img { transition: transform 0.3s ease; }
.member-card:hover img { transform: scale(1.1); }

/* HILANGKAN Popup Tooltip */
.member-popup { display: none !important; }

/* Gambar Struktur */
.struktur-img-wrapper {
  position: relative;
  cursor: zoom-in;
  transition: all 0.3s ease;
  border-radius: 18px;
  overflow: hidden;
}

.struktur-img-wrapper:hover {
  transform: scale(1.02);
  box-shadow: 0 20px 50px rgba(0,0,0,0.3) !important;
}

/* Modal Styling */
.modal-content {
  border-radius: 15px;
  overflow: hidden;
}
.modal-header {
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  color: white;
  border: none;
}
.modal-footer { border-top: 2px solid #f0f0f0; }

/* =========================================================
   PERMINTAAN KAMU:
   MOBILE 2 FOTO PER BARIS + JIKA GANJIL (foto ke-13) RAPI DI TENGAH
   ========================================================= */
@media (max-width: 576px) {
  /* tinggi foto biar pas 2 kolom */
  .member-card img{
    height: 190px !important;
    object-fit: cover;
  }

  /* rapikan padding & font agar muat */
  .member-card .card-body{
    padding: 10px 10px 12px;
  }
  .member-card .card-title{
    font-size: .95rem;
    line-height: 1.1;
  }
  .member-card .card-text{
    font-size: .78rem;
    line-height: 1.1;
  }
}
</style>

<!-- ==================== HERO SECTION (BANNER) ==================== -->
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
           style="background-image: url('<?= $banner_url; ?>');"></div>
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
             style="background-image: url('<?= $banner_url; ?>');"></div>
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
  const desktopSlides = document.querySelectorAll(".hero-slider-container .hero-slide");
  let currentDesktopIndex = 0;

  function showSlide(index) {
    desktopSlides.forEach((slide, i) => {
      slide.classList.remove('active', 'prev');
      if (i === index) slide.classList.add('active');
      else if (i < index) slide.classList.add('prev');
    });
  }

  if (desktopSlides.length > 1) {
    setInterval(() => {
      currentDesktopIndex = (currentDesktopIndex + 1) % desktopSlides.length;
      showSlide(currentDesktopIndex);
    }, 6000);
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

<!-- ======= Struktur Organisasi Section ======= -->
<section id="team" class="team py-5 bg-light">
  <div class="container">

    <div class="sotk-page-title" data-aos="fade-up">
      <h2>Bagan Struktur Organisasi</h2>
    </div>

    <div class="text-center mb-5" data-aos="zoom-in">
      <div class="struktur-img-wrapper">
        <img src="assets/img/struktur/strukturorganisasi.jpg" alt="Struktur Organisasi"
             class="img-fluid shadow-lg" style="max-width: 100%; height: auto;">
      </div>
    </div>

    <div class="sotk-page-title" data-aos="fade-up">
      <h3 class="fw-semibold">Struktur Anggota</h3>
    </div>

    <!-- PENTING: justify-content-center agar item terakhir (jika ganjil) otomatis CENTER -->
    <div class="row justify-content-center">
      <?php
      $query = mysqli_query($conn, "SELECT * FROM struktur_anggota ORDER BY id_strukturanggota ASC");
      if (!$query) {
        echo "<div class='alert alert-danger'>Query Error: " . mysqli_error($conn) . "</div>";
      } elseif (mysqli_num_rows($query) == 0) {
        echo "<div class='alert alert-warning'>Belum ada data struktur anggota.</div>";
      } else {
        while ($row = mysqli_fetch_assoc($query)) {
          $id = $row['id_strukturanggota'];
          $nama = htmlspecialchars($row['nama']);
          $jabatan = htmlspecialchars($row['jabatan']);
          $foto = htmlspecialchars($row['foto']);
      ?>

      <!-- MOBILE: col-6 => 2 kolom per baris
           MD: 2 kolom
           LG: 3 kolom
           XL: 4 kolom
      -->
      <div class="col-6 col-md-6 col-lg-4 col-xl-3 mb-4 d-flex" data-aos="fade-up">
        <div class="card member-card shadow-sm w-100">
          <a href="#previewModal<?= $id ?>" data-bs-toggle="modal" style="text-decoration: none;">
            <div style="position: relative; overflow: hidden;">
              <img src="assets/img/struktur/<?= $foto ?>" class="card-img-top"
                   alt="<?= $nama ?>" style="height: 300px; object-fit: cover;">
              <div class="member-popup">
                <i class="fas fa-search-plus me-2"></i>Klik untuk Preview
              </div>
            </div>
          </a>
          <div class="card-body text-center">
            <h5 class="card-title fw-bold mb-1"><?= $nama ?></h5>
            <p class="card-text text-muted"><?= $jabatan ?></p>
          </div>
        </div>
      </div>

      <!-- MODAL PREVIEW -->
      <div class="modal fade" id="previewModal<?= $id ?>" tabindex="-1"
           aria-labelledby="previewModalLabel<?= $id ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                <i class="fas fa-user-circle me-2"></i><?= $nama ?> - <?= $jabatan ?>
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
              <img src="assets/img/struktur/<?= $foto ?>" class="img-fluid rounded shadow"
                   alt="<?= $nama ?>" style="max-height: 500px;">
            </div>
            <div class="modal-footer justify-content-center">
              <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                <i class="fas fa-times me-2"></i>Tutup
              </button>
            </div>
          </div>
        </div>
      </div>

      <?php
        }
      }
      ?>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>

<!-- ===== JavaScript dan Library ===== -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<script>
AOS.init({
  duration: 800,
  easing: 'ease-in-out',
  once: true,
});

document.addEventListener('DOMContentLoaded', function() {
  const strukturImg = document.querySelector('.struktur-img-wrapper');
  if (strukturImg) {
    strukturImg.addEventListener('click', function() {
      const img = this.querySelector('img');
      const modal = document.createElement('div');
      modal.className = 'modal fade show';
      modal.style.display = 'block';
      modal.style.backgroundColor = 'rgba(0,0,0,0.9)';
      modal.innerHTML = `
        <div class="modal-dialog modal-xl modal-dialog-centered">
          <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center p-0">
              <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                onclick="this.closest('.modal').remove()"></button>
              <img src="${img.src}" class="img-fluid" alt="Struktur Organisasi" style="max-height: 90vh;">
            </div>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
      modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.remove();
      });
    });
  }
});
</script>
