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
/* ==================== BANNER (SAMA DENGAN PROFILE/LISTING/BELANJA) ==================== */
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
  height: 100vh; /* index biasanya full layar */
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

/* Mobile cards container */
.mobile-banner-scroll {
  display: none;
}

@media (max-width: 768px) {
  .hero-slider-container {
    display: none !important;
  }

  #hero {
    padding: 15px 0;
  }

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
  .mobile-banner-card { height: 220px; }
}
</style>

<!-- ==================== HERO SECTION - BANNER ==================== -->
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

    if (window.innerWidth <= 768 && mobileCards.length > 1) {
      currentMobileIndex = 0;
      mobileSlider.style.transform = 'translateX(0px)';

      if (window.mobileSliderInterval) {
        clearInterval(window.mobileSliderInterval);
      }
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

	


	<!-- INFORMASI DESA SECTION -->
<?php
// Ambil data informasi desa terbaru
$info_query = mysqli_query($conn, "SELECT * FROM informasi_desa ORDER BY dibuat_pada DESC LIMIT 1");
$info_desa = mysqli_fetch_assoc($info_query);

// Jika ada data informasi desa
if ($info_desa):
?>

<!-- CSS Khusus untuk Section Ini -->
<style>
        .section-title-custom {
            position: relative;
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title-custom h2 {
            display: inline-block;
            position: relative;
            font-weight: bold;
            padding-bottom: 15px;
            margin-bottom: 0;
            background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
           -webkit-background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: textShine 3s ease-in-out infinite;
        }

        @keyframes textShine {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .section-title-custom h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 3px;
             background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
            border-radius: 2px;
            animation: expandLine 2s ease-in-out infinite;
        }

        @keyframes expandLine {
            0%, 100% { 
                width: 80%; 
            }
            50% { 
                width: 100%; 
            }
        }

        /* Efek Hover untuk Card */
        .info-card {
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }

        /* Popup Tooltip */
        .info-popup {
            position: absolute;
            bottom: 110%;
            left: 50%;
            transform: translateX(-50%) scale(0);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
            white-space: nowrap;
            z-index: 1000;
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .info-popup::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 8px solid transparent;
            border-top-color: rgba(0, 0, 0, 0.9);
        }

        .info-card:hover .info-popup {
            transform: translateX(-50%) scale(1);
            opacity: 1;
        }

        /* Border Samping untuk Tentang Desa */
        .border-info {
            border-left: 4px solid #17a2b8 !important;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Warna teks di dalam semua card */
.info-card .card-text {
    color: #000000 !important;
}

.info-card ul li {
    color: #000000 !important;
}

.info-card .card-title {
    color: #000000 !important;
}
    </style>

<section id="informasi-desa" class="py-5 bg-white">
  <div class="container">
    <!-- Judul dengan Garis Bawah di Tengah -->
    <div class="section-title-custom" data-aos="fade-up">
      <h2><?= htmlspecialchars($info_desa['judul']) ?></h2>
    </div>

    <div class="row g-4">
      <!-- Deskripsi Desa dengan Border Samping -->
      <div class="col-lg-12 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm h-100 info-card border-info">
          <div class="card-body">
            <h5 class="card-title mb-3">
              <i class="fas fa-info-circle text-info me-2"></i>Tentang Desa
            </h5>
            <p class="card-text text-muted" style="text-align: justify; line-height: 1.8;">
              <?= nl2br(htmlspecialchars($info_desa['deskripsi'])) ?>
            </p>
            <!-- Popup Tooltip -->
            <div class="info-popup">
              <i class="fas fa-mouse-pointer me-1"></i> Detail Informasi
            </div>
          </div>
        </div>
      </div>

      <!-- Alamat -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card shadow-sm h-100 border-start border-primary border-4 info-card">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="icon-box bg-primary text-white rounded-circle p-3 me-3">
                <i class="fas fa-map-marker-alt fa-lg"></i>
              </div>
              <h5 class="card-title mb-0">Alamat Kantor Desa</h5>
            </div>
            <p class="card-text text-muted">
              <?= nl2br(htmlspecialchars($info_desa['alamat'])) ?>
            </p>
            <!-- Popup Tooltip -->
            <div class="info-popup">
              <i class="fas fa-map-marked-alt me-1"></i> Lihat lokasi di peta
            </div>
          </div>
        </div>
      </div>

      <!-- Jam Operasional -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow-sm h-100 border-start border-success border-4 info-card">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="icon-box bg-success text-white rounded-circle p-3 me-3">
                <i class="fas fa-clock fa-lg"></i>
              </div>
              <h5 class="card-title mb-0">Jam Operasional</h5>
            </div>
            <p class="card-text text-muted">
              <?= nl2br(htmlspecialchars($info_desa['jam_operasional'])) ?>
            </p>
            <!-- Popup Tooltip -->
            <div class="info-popup">
              <i class="fas fa-business-time me-1"></i> Waktu pelayanan kantor desa
            </div>
          </div>
        </div>
      </div>

      <!-- Layanan -->
      <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="400">
        <div class="card shadow-sm h-100 border-start border-warning border-4 info-card">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="icon-box bg-warning text-white rounded-circle p-3 me-3">
                <i class="fas fa-concierge-bell fa-lg"></i>
              </div>
              <h5 class="card-title mb-0">Layanan Desa</h5>
            </div>
            <?php if (!empty($info_desa['layanan'])): ?>
              <ul class="list-unstyled text-muted mb-0">
                <?php 
                // Pisahkan layanan berdasarkan baris baru atau koma
                $layanan_list = preg_split('/[\n,]+/', $info_desa['layanan']);
                foreach ($layanan_list as $layanan): 
                  $layanan = trim($layanan);
                  if (!empty($layanan)):
                ?>
                  <li class="mb-2">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <?= htmlspecialchars($layanan) ?>
                  </li>
                <?php 
                  endif;
                endforeach; 
                ?>
              </ul>
            <?php else: ?>
              <p class="card-text text-muted">Informasi layanan akan segera diperbarui</p>
            <?php endif; ?>
            <!-- Popup Tooltip -->
            <div class="info-popup">
              <i class="fas fa-hands-helping me-1"></i> Daftar layanan yang tersedia
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>



<style>
/* ====== (CSS lain tetap sama seperti punyamu) ====== */

/* Hint geser */
.sotk-swipe-hint{
  display:none;
  margin-top:8px;
  font-weight:700;
  font-size:.95rem;
  color:#0aa07a;
  user-select:none;
}
.sotk-swipe-hint span{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:8px 14px;
  border-radius:999px;
  background:rgba(10,160,122,.10);
  border:1px solid rgba(10,160,122,.20);
}
.sotk-swipe-hint b{ font-weight:900; }
.sotk-swipe-hint i{
  font-style:normal;
  display:inline-block;
  animation:hintArrow 1.2s ease-in-out infinite;
}
@keyframes hintArrow{
  0%,100%{transform:translateX(0);opacity:.9}
  50%{transform:translateX(7px);opacity:1}
}

/* Card */
.sotk-card{
  border-radius:18px !important;
  overflow:hidden;
  border:1px solid rgba(0,0,0,.06) !important;
  box-shadow:0 10px 25px rgba(0,0,0,.08) !important;
  background:#fff;
}
.sotk-card img{
  width:100%;
  height:320px;
  object-fit:cover;
}
.sotk-card .card-body{ padding:16px 16px 18px; }
.sotk-card .card-body h5{
  margin:0 0 4px;
  font-weight:900;
  color:#1f2937;
  font-size:1.08rem;
}
.sotk-card .card-body p{
  margin:0;
  color:#6b7280;
  font-size:.95rem;
}

/* Desktop/Mobile switch */
.sotk-desktop{ display:block; }
.sotk-mobile{ display:none; }

/* ===================== MOBILE FIX (card kecil & item no.2 tidak kelihatan) ===================== */
@media (max-width: 991.98px){
  .sotk-desktop{ display:none; }
  .sotk-mobile{ display:block; }
  .sotk-swipe-hint{ display:inline-block; }

  /* WRAPPER ini yang "menutup" sisi kanan supaya item berikutnya tidak bocor */
  .sotk-hwrap{
    position:relative;
    overflow:hidden;            /* PENTING: sembunyikan yang lewat kanan/kiri */
  }

  .sotk-hscroll{
    display:flex !important;
    flex-wrap:nowrap !important;
    overflow-x:auto !important; /* tetap bisa geser */
    overflow-y:hidden !important;
    gap:0 !important;           /* gap kita pindah ke padding item supaya aman */

    scroll-snap-type:x mandatory;
    -webkit-overflow-scrolling:touch;

    /* jangan pake negative margin lagi, biar tidak bocor */
    padding: 10px 0 16px !important;
    margin: 0 !important;

    scrollbar-width:none;
  }
  .sotk-hscroll::-webkit-scrollbar{ height:0; }

  /* 1 item = 100% viewport scroll */
  .sotk-hitem{
    flex:0 0 100% !important;
    max-width:100% !important;
    scroll-snap-align:start;
    scroll-snap-stop:always;

    /* ini yang bikin card lebih kecil tapi tetap center */
    padding: 0 18px !important;  /* kanan kiri jarak */
    box-sizing:border-box;
  }

  /* card dibuat lebih kecil lebarnya */
  .sotk-hitem .sotk-card{
    width: 92% !important;       /* <--- kecilkan (ubah 88-94% sesuai selera) */
    margin: 0 auto !important;   /* center */
  }

  /* sedikit kecilkan foto juga biar proporsional */
  .sotk-card img{ height:300px; }
}

/* Button tetap */
.btn-lihat-lengkap{
  border-radius:50px;
  padding:12px 30px;
  font-weight:700;
  background:transparent !important;
  border:2px solid #0aa07a !important;
  color:#374151 !important;
  display:inline-flex;
  align-items:center;
  gap:8px;
  box-shadow:0 5px 20px rgba(10,160,122,.15);
  transition:all .3s ease;
}
.btn-lihat-lengkap:hover{
  transform:translateY(-3px);
  background:#0aa07a !important;
  color:#fff !important;
  box-shadow:0 5px 15px rgba(10,160,122,.4);
}
/* PAKSA JUDUL & DESKRIPSI TETAP DI TENGAH (desktop + mobile) */
.sotk-title-custom{
  text-align: center !important;
  margin-left: auto !important;
  margin-right: auto !important;
  width: 100% !important;
}

.sotk-title-custom h2,
.sotk-title-custom p,
.sotk-title-custom .sotk-swipe-hint{
  text-align: center !important;
  justify-content: center !important;
}

.sotk-swipe-hint{
  width: 100%;
}

</style>

<section id="preview-sotk" class="team bg-white py-5">
  <div class="container">

    <div class="sotk-title-custom" data-aos="zoom-out">
      <h2>Struktur Organisasi</h2>
      <p class="text-muted mt-3">Cuplikan struktur perangkat desa kami</p>
      <div class="sotk-swipe-hint">
        <span><b>Geser</b> untuk melihat lebih banyak <i>→</i></span>
      </div>
    </div>

    <!-- DESKTOP: tetap 4 -->
    <div class="sotk-desktop">
      <div class="row justify-content-center">
        <?php
          $struktur_desktop = mysqli_query($conn, "SELECT * FROM struktur_anggota ORDER BY id_strukturanggota ASC LIMIT 4");
          while ($row = mysqli_fetch_assoc($struktur_desktop)) {
            $nama = htmlspecialchars($row['nama']);
            $jabatan = htmlspecialchars($row['jabatan']);
            $foto = htmlspecialchars($row['foto']);
        ?>
        <div class="col-xl-3 col-md-4 col-sm-6 mb-4" data-aos="fade-up">
          <div class="card sotk-card h-100">
            <img src="assets/img/struktur/<?= $foto ?>" class="card-img-top" alt="<?= $nama ?>">
            <div class="card-body text-center">
              <h5><?= $nama ?></h5>
              <p><?= $jabatan ?></p>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>

    <!-- MOBILE: 6 geser samping -->
    <div class="sotk-mobile sotk-hwrap" data-aos="fade-up">
      <div class="sotk-hscroll">
        <?php
          $struktur_mobile = mysqli_query($conn, "SELECT * FROM struktur_anggota ORDER BY id_strukturanggota ASC LIMIT 6");
          while ($row = mysqli_fetch_assoc($struktur_mobile)) {
            $nama = htmlspecialchars($row['nama']);
            $jabatan = htmlspecialchars($row['jabatan']);
            $foto = htmlspecialchars($row['foto']);
        ?>
        <div class="sotk-hitem">
          <div class="card sotk-card">
            <img src="assets/img/struktur/<?= $foto ?>" class="card-img-top" alt="<?= $nama ?>">
            <div class="card-body text-center">
              <h5><?= $nama ?></h5>
              <p><?= $jabatan ?></p>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>

    <div class="text-center mt-4" data-aos="fade-up">
      <a href="sotk.php" class="btn btn-outline-primary btn-lg btn-lihat-lengkap">
        Lihat Struktur Lengkap <i class="bi bi-arrow-right-circle ms-2"></i>
      </a>
    </div>

  </div>
</section>

	   <!-- CSS Khusus untuk Berita -->
<style>
/* ============================================
   BERITA SECTION (OPSI A)
   Desktop: 4 card
   Mobile: scroll bawah 1 kolom
   ============================================ */

/* Background Section */
.berita-section {
  background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
  position: relative;
  overflow: hidden;
  padding: 80px 0;
}

.berita-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: -50%;
  width: 200%;
  height: 100%;
  background: radial-gradient(circle, rgba(0, 123, 255, 0.02) 1px, transparent 1px);
  background-size: 30px 30px;
  animation: movePattern 60s linear infinite;
}

@keyframes movePattern {
  0% { transform: translateX(0); }
  100% { transform: translateX(30px); }
}

/* Title Styling */
.berita-title-custom {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
  z-index: 1;
}

.berita-title-custom h2 {
  display: inline-block;
  position: relative;
  font-weight: 800;
  padding-bottom: 15px;
  margin-bottom: 0;
  font-size: 2.5rem;
  background: linear-gradient(135deg, #089c6f 0%, #0aa07a 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.berita-title-custom h2::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80%;
  height: 4px;
  background: linear-gradient(to right, #e0a538 0%, #daa035);
  border-radius: 2px;
  animation: expandLine 2s ease-in-out infinite;
}

@keyframes expandLine {
  0%, 100% { width: 80%; }
  50% { width: 100%; }
}

.berita-title-custom .text-muted {
  color: #000000 !important;
  font-weight: 400;
}

/* ============================================
   BERITA CARD (lebih premium)
   ============================================ */
.berita-card {
  position: relative;
  overflow: hidden;
  background: #fff;
  border-radius: 16px;
  border: 1.5px solid rgba(10, 160, 122, 0.18) !important; /* hijau tipis */
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.berita-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(8, 156, 111, 0.06) 0%, rgba(10, 160, 122, 0.06) 100%);
  opacity: 0;
  transition: opacity 0.25s ease;
  z-index: 1;
  pointer-events: none;
}

.berita-card:hover::before { opacity: 1; }

.berita-card:hover {
  transform: translateY(-8px);
  border-color: rgba(10, 160, 122, 0.35) !important;
  box-shadow: 0 18px 45px rgba(0,0,0,0.16) !important;
}

/* Image Wrapper */
.berita-card-img-wrapper {
  position: relative;
  overflow: hidden;
  height: 240px;
  border-radius: 16px 16px 0 0;
}

.berita-card img {
  height: 100%;
  width: 100%;
  object-fit: cover;
  transform: scale(1.01);
  transition: transform .35s ease;
}

.berita-card:hover img { transform: scale(1.07); }

/* Overlay halus biar teks badge tetap jelas */
.berita-card-img-wrapper::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, rgba(0,0,0,0.0) 40%, rgba(0,0,0,0.45) 100%);
  opacity: .15;
  transition: opacity .25s ease;
}

.berita-card:hover .berita-card-img-wrapper::after { opacity: .35; }

/* Badge Tanggal */
.berita-badge {
  position: absolute;
  top: 16px;
  right: 16px;
  padding: 8px 14px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 800;
  color: #111827;
  z-index: 5;
  background: rgba(255, 255, 255, 0.92);
  border: 1px solid rgba(17, 24, 39, 0.08);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
  backdrop-filter: blur(10px);
}

/* Card Body */
.berita-card .card-body {
  padding: 18px 20px 18px;
  position: relative;
  z-index: 2;
}

/* Judul - rapikan tinggi pakai line clamp */
.berita-card .card-title {
  color: #1f2937;
  font-size: 1.12rem;
  font-weight: 800;
  margin-bottom: 10px;
  line-height: 1.35;

  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.berita-card:hover .card-title { color: #089c6f; }

/* Deskripsi - rapikan juga */
.berita-card .card-text {
  color: #000000 !important;
  font-size: 14px;
  line-height: 1.65;
  font-weight: 400;

  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Footer info */
.berita-card .border-top {
  border-color: rgba(17,24,39,0.10) !important;
}

.berita-card small {
  font-size: 0.85rem;
  color: #6b7280;
}

/* Button Baca */
.btn-baca {
  width: 100%;
  justify-content: center;
  background: #0aa07a !important;
  color: #ffffff !important;
  border: none !important;
  padding: 11px 18px;
  border-radius: 999px;
  font-weight: 800;
  font-size: 14px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
  box-shadow: 0 8px 18px rgba(10,160,122,0.28);
}

.btn-baca:hover {
  background: #078f6c !important;
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(10,160,122,0.38);
}

/* Button Lihat Semua */
.btn-lihat-detail {
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
  border-radius: 999px;
  padding: 12px 30px;
  font-weight: 700;
  background-color: transparent !important;
  border: 2px solid #0aa07a !important;
  color: #374151 !important;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 8px 22px rgba(10, 160, 122, 0.14);
}

.btn-lihat-detail:hover {
  transform: translateY(-3px);
  background-color: #0aa07a !important;
  color: #ffffff !important;
  border-color: #0aa07a !important;
  box-shadow: 0 10px 25px rgba(10, 160, 122, 0.35);
}

.btn-lihat-detail i {
  transition: transform 0.3s ease;
  font-size: 14px;
}

.btn-lihat-detail:hover i.bi-arrow-right-circle { transform: translateX(5px); }

/* Empty state */
.alert-info {
  border: none;
  border-radius: 20px;
  background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
  color: #1976d2;
  box-shadow: 0 5px 20px rgba(25, 118, 210, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
  .berita-section { padding: 60px 0; }
  .berita-title-custom h2 { font-size: 2rem; }
  .berita-card-img-wrapper { height: 220px; }
  .berita-card .card-body { padding: 16px 16px 16px; }
}
</style>

<!-- BERITA (OPSI A) -->
<section class="py-5 berita-section">
  <div class="container">

    <div class="berita-title-custom" data-aos="fade-up">
      <h2>Berita Terbaru</h2>
      <p class="text-muted mt-3">Informasi dan kabar terkini dari Desa Pancaroba</p>
    </div>

    <!-- Desktop: 4 kolom | Mobile: 1 kolom -->
    <div class="row row-cols-1 row-cols-md-4 g-4">
      <?php
      $query = "SELECT id, nama, slug, image, deskripsi, created_at FROM berita ORDER BY created_at DESC LIMIT 4";
      $result = mysqli_query($conn, $query);

      if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          $judul = htmlspecialchars($row['nama']);
          $slug = htmlspecialchars($row['slug']);
          $image = !empty($row['image'])
              ? 'uploads/berita/' . $row['image']
              : 'https://picsum.photos/seed/' . $row['id'] . '/400/250';

          $deskripsi = strip_tags($row['deskripsi']);
          $deskripsi = mb_substr($deskripsi, 0, 150) . '...';

          $tanggal = date('d M Y', strtotime($row['created_at']));
      ?>
        <div class="col" data-aos="fade-up" data-aos-delay="100">
          <div class="card berita-card h-100">
            <div class="berita-card-img-wrapper">
              <img src="<?= $image ?>" class="card-img-top" alt="<?= $judul ?>">
              <span class="berita-badge">
                <i class="far fa-calendar-alt me-1"></i><?= $tanggal ?>
              </span>
            </div>

            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= $judul ?></h5>

              <p class="card-text flex-grow-1"><?= htmlspecialchars($deskripsi) ?></p>

              <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                <small class="text-muted">
                  <i class="fas fa-user-shield me-1"></i>Administrator
                </small>
                <small class="text-muted">
                  <i class="far fa-clock me-1"></i><?= $tanggal ?>
                </small>
              </div>

              <a href="berita-detail.php?slug=<?= $slug ?>" class="btn btn-sm btn-primary mt-3 btn-baca">
                <i class="fas fa-book-reader"></i> Baca Selengkapnya
              </a>
            </div>
          </div>
        </div>
      <?php
        }
      } else {
        echo '<div class="col-12"><p class="text-center alert alert-info">Tidak ada berita untuk ditampilkan.</p></div>';
      }
      ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="berita.php" class="btn btn-outline-primary btn-lg btn-lihat-detail">
        <i class="fas fa-newspaper"></i> Lihat Semua Berita <i class="bi bi-arrow-right-circle"></i>
      </a>
    </div>

  </div>
</section>



       <!-- ===================== SECTION PRODUK (REVISI: DESKTOP 4, MOBILE 2 KOLOM) ===================== -->

<!-- CSS Khusus untuk Section Produk -->
<style>
/* Background Section */
#belanja-home {
  background: linear-gradient(135deg, #ffffffff 0%, #ffffffff 100%);
  position: relative;
  overflow: hidden;
}

#belanja-home::before {
  content: '';
  position: absolute;
  top: 0;
  left: -50%;
  width: 200%;
  height: 100%;
  background: radial-gradient(circle, rgba(82, 108, 88, 0.02) 1px, transparent 1px);
  background-size: 30px 30px;
  animation: movePatternProduk 60s linear infinite;
}

@keyframes movePatternProduk {
  0% { transform: translateX(0); }
  100% { transform: translateX(30px); }
}

/* Title Styling */
.produk-title-custom {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
  z-index: 1;
}

.produk-title-custom h2 {
  display: inline-block;
  position: relative;
  font-weight: 800;
  padding-bottom: 15px;
  margin-bottom: 0;
  font-size: 2.5rem;
  background: linear-gradient(135deg, #38ac89ff 0%, #38c759ff 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.produk-title-custom h2::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80%;
  height: 4px;
  background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
  border-radius: 2px;
  animation: expandLineProduk 2s ease-in-out infinite;
}

@keyframes expandLineProduk {
  0%, 100% { width: 80%; }
  50% { width: 100%; }
}

.produk-title-custom .lead {
  color: #6c757d;
  font-weight: 400;
}

/* Product Card - Halus & Rapi */
.product-card-home {
  transition: all 0.35s ease;
  cursor: pointer;
  position: relative;
  border-radius: 18px;
  overflow: hidden; /* kunci agar isi ikut melengkung */
  background: #fff;
  box-shadow: 0 10px 26px rgba(0,0,0,0.08);
  border: 1.5px solid rgba(10,160,122,0.16);
}

.product-card-home::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(10, 160, 122, 0.05) 0%, rgba(40, 167, 69, 0.05) 100%);
  opacity: 0;
  transition: opacity 0.25s ease;
  z-index: 1;
  pointer-events: none;
}

.product-card-home:hover::before { opacity: 1; }

.product-card-home:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 40px rgba(0,0,0,0.15);
  border-color: rgba(10,160,122,0.30);
}

/* Image Wrapper */
.product-img-wrapper {
  position: relative;
  overflow: hidden;
  height: 250px;
}

.product-card-home .product-img {
  transition: transform 0.45s ease;
  height: 100%;
  width: 100%;
  object-fit: cover;
}

.product-card-home:hover .product-img {
  transform: scale(1.06);
}

/* Overlay */
.product-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, transparent 35%, rgba(0,0,0,0.55) 100%);
  opacity: 0.14;
  transition: opacity 0.25s ease;
}
.product-card-home:hover .product-overlay { opacity: 0.28; }

/* ===== BADGE HARGA (tetap ORANGE + PUTIH) ===== */
.product-badge{
  position: absolute;
  top: 12px;
  right: 12px;
  background: linear-gradient(135deg, #ffc107 0%, #ec9109ff 100%);
  color: #ffffff;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 800;
  z-index: 5;
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

/* ===== FOOTER: rapikan harga & tombol ===== */
.product-card-home .card-footer{
  background: #fff;
  border-top: 1px solid rgba(17,24,39,0.10);
  padding: 10px 12px;              /* lebih tipis */
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

/* Harga: Rp + nominal SEJAJAR (sampingan) */
.product-card-home .product-price{
  display: inline-flex;
  align-items: baseline;
  gap: 6px;                         /* jarak Rp - angka */
  color: #089c6fff;
  font-weight: 900;
  line-height: 1;
  white-space: nowrap;
}

/* opsional: kecilkan "Rp" biar elegan */
.product-card-home .product-price .rp{
  font-size: 0.85em;
  opacity: 0.95;
}

/* angka harga */
.product-card-home .product-price .amount{
  font-size: 1.05em;
}

/* Tombol Detail: kecil, persegi panjang, tidak terlalu lebar */
.btn-detail-produk{
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 8px 12px;                /* kecil */
  border-radius: 12px;              /* persegi panjang rounded */
  font-weight: 800;
  font-size: 0.9rem;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  border: none;
  color: #fff !important;
  white-space: nowrap;
}

/* icon mata: jangan kebesaran */
.btn-detail-produk i{
  font-size: 0.95em;
}

.btn-detail-produk:hover{
  transform: translateY(-2px);
  box-shadow: 0 10px 18px rgba(8,156,111,0.25);
}

/* ===== MOBILE: lebih kecil lagi biar muat 2 kolom ===== */
@media (max-width: 768px){
  .product-card-home .card-footer{
    padding: 9px 10px;
    gap: 8px;
  }

  .product-card-home .product-price{
    gap: 5px;
  }

  .btn-detail-produk{
    padding: 7px 10px;
    border-radius: 10px;
    font-size: 0.82rem;
    gap: 6px;
  }
}


.btn-detail-produk:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 22px rgba(8,156,111,0.28);
}

/* Button Lihat Semua - Border Hijau & teks abu */
.btn-lihat-belanja {
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
  border-radius: 50px;
  padding: 12px 34px;
  font-weight: 800;
  font-size: 1.05rem;

  border: 2px solid #0aa07a !important;
  background: transparent !important;
  color: #374151 !important;

  box-shadow: 0 5px 20px rgba(10, 160, 122, 0.15);
}

.btn-lihat-belanja:hover {
  background: #0aa07a !important;
  color: #fff !important;
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(10, 160, 122, 0.28);
}

.btn-lihat-belanja i { transition: transform 0.2s ease; }
.btn-lihat-belanja:hover i.bi-arrow-right-circle { transform: translateX(5px); }

/* Carousel Controls */
.product-card-home .carousel-control-prev,
.product-card-home .carousel-control-next {
  width: 42px;
  height: 42px;
  top: 50%;
  transform: translateY(-50%);
  opacity: 0;
  transition: all 0.25s ease;
  background: rgba(10,160,122,0.88);
  border-radius: 50%;
  margin: 0 12px;
  backdrop-filter: blur(10px);
}

.product-card-home:hover .carousel-control-prev,
.product-card-home:hover .carousel-control-next { opacity: 1; }

.product-card-home .carousel-control-prev:hover,
.product-card-home .carousel-control-next:hover {
  background: rgba(10,160,122,1);
  transform: translateY(-50%) scale(1.08);
}

.product-card-home .carousel-control-prev-icon,
.product-card-home .carousel-control-next-icon {
  width: 18px;
  height: 18px;
}

/* Empty State */
.alert-info {
  border: none;
  border-radius: 18px;
  background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
  color: #1976d2;
  box-shadow: 0 5px 20px rgba(25, 118, 210, 0.1);
}

/* ===================== RESPONSIVE (MOBILE 2 KOLOM) ===================== */
@media (max-width: 768px) {
  .produk-title-custom h2 { font-size: 2rem; }
  .product-img-wrapper { height: 155px; }

  .product-card-home .card-body { padding: 12px; }
  .product-card-home .product-title { font-size: 0.95rem; }
  .product-card-home .product-description {
    font-size: 0.78rem;
    -webkit-line-clamp: 1;
  }

  .product-card-home .card-footer { padding: 10px 12px; }
  .product-card-home .product-price { font-size: 0.95rem; }

  .btn-detail-produk { padding: 7px 10px; border-radius: 10px; font-size: 0.85rem; }
  .btn-lihat-belanja { padding: 11px 26px; font-size: 1rem; }
}

@media (max-width: 390px) {
  .product-img-wrapper { height: 145px; }
  .product-card-home .product-title { font-size: 0.92rem; }
  .btn-detail-produk { font-size: 0.80rem; }
}
</style>

<!-- Section Produk -->
<section id="belanja-home" class="py-5">
  <div class="container">
    <!-- Judul -->
    <div class="produk-title-custom" data-aos="fade-up">
      <h2>Produk Unggulan Desa</h2>
      <p class="lead text-muted mt-3">Berbagai produk kreatif hasil karya masyarakat Desa Pancaroba</p>
    </div>

    <!--
      Revisi GRID:
      - Mobile: 2 kolom (row-cols-2)
      - md: 3 kolom
      - lg: 4 kolom (DESKTOP)
    -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
      <?php
      // Revisi: LIMIT jadi 4 agar desktop tampil 4 produk unggulan
      $query = "SELECT * FROM belanja ORDER BY created_at DESC LIMIT 4";
      $result = mysqli_query($conn, $query);

      if ($result && mysqli_num_rows($result) > 0) {
        $delay = 0;
        while ($product = mysqli_fetch_assoc($result)) {
          $image_list = array_filter(array_map('trim', explode(',', (string)$product['image'])));
          $max_images = array_slice($image_list, 0, 3);

          $price = number_format((int)$product['harga'], 0, ',', '.');

          $plain_desc = strip_tags((string)$product['deskripsi']);
          $short_desc = (mb_strlen($plain_desc) > 100) ? (mb_substr($plain_desc, 0, 100) . '...') : $plain_desc;

          $delay += 80;
      ?>
          <div class="col" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="card product-card-home h-100">
              <div class="product-img-wrapper">
                <div id="carousel<?= (int)$product['id'] ?>" class="carousel slide h-100" data-bs-ride="carousel">
                  <div class="carousel-inner h-100">
                    <?php if (!empty($max_images)): ?>
                      <?php foreach ($max_images as $index => $img_name): ?>
                        <div class="carousel-item h-100 <?= $index == 0 ? 'active' : '' ?>">
                          <img src="uploads/belanja/<?= htmlspecialchars($img_name) ?>" class="product-img" alt="<?= htmlspecialchars($product['nama']) ?>">
                        </div>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <div class="carousel-item h-100 active">
                        <img src="assets/img/noimage.png" class="product-img" alt="<?= htmlspecialchars($product['nama']) ?>">
                      </div>
                    <?php endif; ?>
                  </div>

                  <?php if (count($max_images) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= (int)$product['id'] ?>" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= (int)$product['id'] ?>" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                  <?php endif; ?>
                </div>

                <div class="product-overlay"></div>

                <span class="product-badge">
                  <i class="fas fa-tag me-1"></i>Rp <?= $price ?>
                </span>
              </div>

              <div class="card-body">
                <h5 class="product-title"><?= htmlspecialchars($product['nama']) ?></h5>
                <p class="product-description"><?= htmlspecialchars($short_desc) ?></p>
              </div>

              <div class="card-footer d-flex justify-content-between align-items-center">
                <span class="product-price">
  <span class="rp">Rp</span>
  <span class="amount"><?= $price ?></span>
</span>

                <a href="produk.php?slug=<?= urlencode($product['slug']) ?>" class="btn btn-sm btn-detail-produk">
                  <i class="fas fa-eye me-1"></i>Detail
                </a>
              </div>
            </div>
          </div>
      <?php
        }
      } else {
        echo '<div class="col-12">
                <div class="alert alert-info text-center py-4">
                  <i class="fas fa-box-open fa-2x mb-2"></i>
                  <p class="mb-0">Belum ada produk tersedia</p>
                </div>
              </div>';
      }
      ?>
    </div>

    <!-- Tombol Lihat Semua -->
    <div class="text-center mt-5" data-aos="fade-up">
      <a href="belanja.php" class="btn btn-outline-success btn-lg btn-lihat-belanja">
        <i class="fas fa-store me-2"></i>Lihat Semua Produk <i class="bi bi-arrow-right-circle ms-2"></i>
      </a>
    </div>
  </div>
</section>




<!-- APBDESA SECTION -->

<?php
// Ambil semua tahun yang tersedia
$tahun_list_query = mysqli_query($conn, "SELECT DISTINCT tahun FROM apbdesa ORDER BY tahun DESC");
$tahun_list = [];
while ($row = mysqli_fetch_assoc($tahun_list_query)) {
    $tahun_list[] = $row['tahun'];
}

// Ambil tahun yang dipilih atau default tahun terbaru
$selected_tahun = $_GET['tahun'] ?? ($tahun_list[0] ?? date('Y'));

// Ambil total data berdasarkan tahun yang dipilih
$apb_query = mysqli_query($conn, "SELECT 
    SUM(pendapatan) AS total_pendapatan,
    SUM(total_belanja) AS total_belanja 
    FROM apbdesa WHERE tahun = '$selected_tahun'
");

$apb = mysqli_fetch_assoc($apb_query);
$total_pendapatan = $apb['total_pendapatan'] ?? 0;
$total_belanja = $apb['total_belanja'] ?? 0;

// Hitung selisih (surplus/defisit)
$selisih = $total_pendapatan - $total_belanja;
$is_surplus = $selisih >= 0;
?>

<style>
.apbdesa-section {
   background: linear-gradient(135deg, #ffffffff 0%, #ffffffff 100%);
    padding: 80px 0;
    position: relative;
    overflow: hidden;
}

.apbdesa-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: -50%;
    width: 200%;
    height: 100%;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.02) 1px, transparent 1px);
    background-size: 30px 30px;
    animation: movePattern 60s linear infinite;
}

@keyframes movePattern {
    0% { transform: translateX(0); }
    100% { transform: translateX(30px); }
}

/* Title dengan garis animasi - SAMA SEPERTI PRODUK */
.apbdesa-title-custom {
    position: relative;
    text-align: center;
    margin-bottom: 3rem;
    z-index: 1;
}

.apbdesa-title-custom h2 {
    display: inline-block;
    position: relative;
    font-weight: 800;
    padding-bottom: 15px;
    margin-bottom: 0;
    font-size: 2.5rem;
    background: linear-gradient(135deg, #38ac89ff 0%, #38c759ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.apbdesa-title-custom h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    height: 4px;
     background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
    border-radius: 2px;
    animation: expandLine 2s ease-in-out infinite;
}

@keyframes expandLine {
    0%, 100% { width: 80%; }
    50% { width: 100%; }
}

.apbdesa-title-custom .subtitle {
    color: #0a0b0bff;
    font-size: 1.1rem;
    margin-top: 15px;
    font-weight: 400;
}

/* Year Dropdown Selector - APBDESA (versi sederhana seperti Infografis) */
.year-selector-wrapper {
    display: inline-block;
    position: relative;
    margin-bottom: 40px;
}

/* Dropdown style: transparan dan minimalis */
.year-dropdown {
    background: transparent;
    color: #0aa07a;
    padding: 10px 20px;
    border: 2px solid #0aa07a;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

/* Hover effect ringan */
.year-dropdown:hover {
    background-color: rgba(255, 255, 255, 0.1);
    border-color: #0aa07a;
}

/* Fokus saat dipilih */
.year-dropdown:focus {
    outline: none;
    border-color: #35c1a6;
    box-shadow: 0 0 0 3px rgba(87, 245, 198, 0.3);
}

/* Style untuk opsi di dalam dropdown */
.year-dropdown option {
    background: transparent;
    color: #0aa07a;
    padding: 10px;
    font-weight: 600;
}


.apbdesa-card {
    background: white;
    border-radius: 20px;
    padding: 35px 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    height: 100%;
    border-top: 5px solid;
}

.apbdesa-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
    pointer-events: none;
}

.apbdesa-card:hover::before {
    opacity: 1;
}

.apbdesa-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(102, 126, 234, 0.2);
}

.apbdesa-card.pendapatan {
    border-top-color: #28a745;
}

.apbdesa-card.belanja {
    border-top-color: #007bff;
}

.apbdesa-card.selisih {
    border-top-color: #ffc107;
}

.apbdesa-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin: 0 auto 20px;
    position: relative;
    z-index: 2;
}

.apbdesa-icon.success {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
}

.apbdesa-icon.primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
}

.apbdesa-icon.warning {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: white;
    box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
}

.apbdesa-card h5 {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 1.15rem;
    position: relative;
    z-index: 2;
}

.apbdesa-card .amount {
    font-size: 1.6rem;
    font-weight: 800;
    margin-bottom: 8px;
    line-height: 1.3;
    position: relative;
    z-index: 2;
}

.apbdesa-card .amount.success { color: #28a745; }
.apbdesa-card .amount.primary { color: #007bff; }
.apbdesa-card .amount.warning { color: #ffc107; }
.apbdesa-card .amount.danger { color: #dc3545; }

.apbdesa-card .label {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
    position: relative;
    z-index: 2;
}

.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    z-index: 2;
}

.status-badge.surplus {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.status-badge.deficit {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
}

/* Info Text dengan border */
.info-text {
    background: #fff;
    color: #374151 ;
    border: 2px solid #0aa07a ;
    border-radius: 20px;
    padding: 20px 25px;
    text-align: center;
    font-weight: 500;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
    transition: all 0.3s ease;
    margin-bottom: 25px;
}

.info-text:hover {
    border-color: #000000ff;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(12, 12, 15, 0.25);
}

.info-text i {
    font-size: 1.5rem;
    margin-bottom: 10px;
}

/* Button Lihat Detail - SAMA SEPERTI BUTTON PRODUK */
/* Button Lihat Detail - HOVER HIJAU #0aa07a */
.btn-detail-lengkap {
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
    border-radius: 50px;
    padding: 15px 40px;
    font-weight: 700;
    font-size: 1.1rem;
    border: 3px solid #0aa07a; /* Border hijau */
    background: white;
    color: #374151;
    box-shadow: 0 5px 20px rgba(10, 160, 122, 0.15); /* Shadow hijau */
    text-decoration: none;
    display: inline-block;
}

.btn-detail-lengkap::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: #0aa07a; /* Background hijau untuk hover */
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
    z-index: -1;
}

.btn-detail-lengkap:hover::before {
    width: 400px;
    height: 400px;
}

.btn-detail-lengkap:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(10, 160, 122, 0.3); /* Shadow hijau saat hover */
    color: white;
    border-color: #0aa07a; /* Border tetap hijau saat hover */
}

.btn-detail-lengkap i {
    transition: transform 0.3s ease;
}

.btn-detail-lengkap:hover i.fa-chart-line {
    transform: scale(1.15);
}

.btn-detail-lengkap:hover i.bi-arrow-right-circle {
    transform: translateX(5px);
}

/* Loading Animation */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.loading-overlay.active {
    display: flex;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 5px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@media (max-width: 768px) {
    .apbdesa-section {
        padding: 60px 0;
    }
    .apbdesa-title-custom h2 {
        font-size: 2rem;
    }
    .apbdesa-card {
        margin-bottom: 20px;
    }
    .btn-detail-lengkap {
        padding: 12px 30px;
        font-size: 1rem;
    }
    .year-dropdown {
        min-width: 180px;
        font-size: 0.95rem;
    }
}
</style>

<!-- Section APBDesa -->
<section class="apbdesa-section">
    <div class="container">
        <!-- Title dengan garis animasi -->
        <div class="apbdesa-title-custom" data-aos="fade-up">
            <h2>APBDesa</h2>
            <p class="subtitle">Anggaran Pendapatan dan Belanja Desa</p>
        </div>

     <!-- Year Selector - APBDESA -->
<div class="text-center" data-aos="fade-up" data-aos-delay="100">
    <div class="year-selector-wrapper">
        <select class="year-dropdown" id="yearSelector" onchange="window.location.href='?tahun='+this.value">
            <?php foreach ($tahun_list as $tahun): ?>
                <option value="<?= $tahun ?>" <?= $tahun == $selected_tahun ? 'selected' : '' ?>>
                    Tahun <?= $tahun ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>


      

      

      <!-- APBDesa Cards -->
<div class="row g-4 mb-5 justify-content-center">
    <!-- Card Pendapatan -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="apbdesa-card pendapatan">
            <div class="apbdesa-icon success">
                <i class="fas fa-arrow-circle-down"></i>
            </div>
            <h5 class="text-center">Total Pendapatan</h5>
            <div class="amount success text-center">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
            </div>
            <p class="label text-center">Pendapatan tahun <?= $selected_tahun ?></p>
        </div>
    </div>

    <!-- Card Belanja -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="apbdesa-card belanja">
            <div class="apbdesa-icon primary">
                <i class="fas fa-arrow-circle-up"></i>
            </div>
            <h5 class="text-center">Total Belanja</h5>
            <div class="amount primary text-center">
                Rp <?= number_format($total_belanja, 0, ',', '.') ?>
            </div>
            <p class="label text-center">Belanja tahun <?= $selected_tahun ?></p>
        </div>
    </div>
</div> 

            
        <!-- Info Box -->
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="500">
            <div class="col-lg-8">
                <div class="info-text">
                    <i class="fas fa-info-circle d-block"></i>
                    <p class="mb-0">
                        Data APBDesa disajikan secara transparan untuk kepentingan publik dan akuntabilitas
                    </p>
                </div>
            </div>
        </div>

        <!-- Button Lihat Detail -->
        <div class="text-center" data-aos="fade-up" data-aos-delay="600">
           <a href="apbdesa.php?tahun=<?= $selected_tahun ?>" class="btn-detail-lengkap">
    <i class="fas fa-chart-line"></i> Lihat Detail Lengkap <i class="bi bi-arrow-right-circle ms-2"></i>
</a>
        </div>
    </div>
</section>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<script>
// Optional: Add loading animation when changing year
document.getElementById('yearSelector')?.addEventListener('change', function() {
    document.getElementById('loadingOverlay').classList.add('active');
});
</script>

<!-- Loading Overlay -->






<!-- End #main -->



<!--Halaman Infografis Penduduk -->

<!--Halaman Infografis Penduduk -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infografis Penduduk</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome CDN - PENTING UNTUK IKON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

<?php
include 'config/db.php';

// Ambil semua tahun dari database
$tahunList = [];
$tahunQuery = mysqli_query($conn, "SELECT DISTINCT tahun FROM infografis ORDER BY tahun DESC");
while ($row = mysqli_fetch_assoc($tahunQuery)) {
  $tahunList[] = $row['tahun'];
}

// Ambil tahun yang dipilih dari URL atau gunakan tahun terbaru (atau tahun sekarang jika kosong)
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : ($tahunList[0] ?? date('Y'));

// Ambil data ringkasan berdasarkan tahun yang dipilih
$q = mysqli_query($conn, "SELECT 
    total_jiwa AS total_penduduk,
    jumlah_laki AS laki,
    jumlah_perempuan AS perempuan,
    dusun AS jumlah_dusun
  FROM infografis
  WHERE tahun = '$tahun'
  LIMIT 1");

// Jika data tidak ditemukan, set default 0 agar tidak error
$ringkas = mysqli_fetch_assoc($q) ?: [
  'total_penduduk' => 0,
  'laki' => 0,
  'perempuan' => 0,
  'jumlah_dusun' => 0
];
?>
<!-- INFOGRAFIS PENDUDUK SECTION -->
<style>
/* Background Section */
.infografis-section {
    background: linear-gradient(135deg, #ffffffff 0%, #ffffffff 100%);
    padding: 80px 0;
    position: relative;
    overflow: hidden;
}

.infografis-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: -50%;
    width: 200%;
    height: 100%;
    background: radial-gradient(circle, rgba(245, 87, 108, 0.02) 1px, transparent 1px);
    background-size: 30px 30px;
    animation: movePattern 60s linear infinite;
    pointer-events: none;
}

@keyframes movePattern {
    0% { transform: translateX(0); }
    100% { transform: translateX(30px); }
}

/* Title */
.infografis-title-custom {
    position: relative;
    text-align: center;
    margin-bottom: 2.2rem;
    z-index: 1;
}

.infografis-title-custom h2 {
    display: inline-block;
    position: relative;
    font-weight: 800;
    padding-bottom: 15px;
    margin-bottom: 0;
    font-size: 2.5rem;
    background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.infografis-title-custom h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    height: 4px;
    background: linear-gradient(to right, #e0a538ff 0%, #daa035ff);
    border-radius: 2px;
    animation: expandLine 2s ease-in-out infinite;
}

@keyframes expandLine {
    0%, 100% { width: 80%; }
    50% { width: 100%; }
}

.infografis-title-custom .subtitle {
    color: #000;
    font-size: 1.1rem;
    margin-top: 15px;
    font-weight: 400;
}

/* Year Dropdown */
.year-selector-infografis {
    display: inline-block;
    position: relative;
    margin-bottom: 28px;
}

.year-dropdown-infografis {
    background: transparent;
    color: #0aa07a;
    padding: 10px 44px 10px 20px;
    border: 2px solid #0aa07a;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    appearance: none;
    -webkit-appearance: none;
}

.year-dropdown-infografis:hover {
    background-color: rgba(87, 245, 198, 0.1);
    border-color: #35c1a6;
}

.year-dropdown-infografis:focus {
    outline: none;
    border-color: #35c1a6;
    box-shadow: 0 0 0 3px rgba(87, 245, 198, 0.3);
}

.year-selector-infografis::after {
    content: '▼';
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #0aa07a;
    font-size: 0.8rem;
    pointer-events: none;
    transition: transform 0.3s ease;
}

.year-selector-infografis:hover::after {
    transform: translateY(-50%) rotate(180deg);
}

/* ===== STAT CARD ===== */
.stat-card-infografis {
    background: white;
    border-radius: 20px;
    padding: 28px 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.35s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
    border-top: 5px solid;
    z-index: 1;

    /* PENTING: center untuk desktop juga */
    text-align: center;
}

.stat-card-infografis::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(240, 147, 251, 0.05) 0%, rgba(245, 87, 108, 0.05) 100%);
    opacity: 0;
    transition: opacity 0.25s ease;
    z-index: 1;
    pointer-events: none;
}

.stat-card-infografis:hover::before {
    opacity: 1;
}

.stat-card-infografis:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(245, 87, 108, 0.18);
}

.stat-card-infografis.total { border-top-color: #f093fb; }
.stat-card-infografis.male  { border-top-color: #4facfe; }
.stat-card-infografis.female{ border-top-color: #ff6a88; }
.stat-card-infografis.dusun { border-top-color: #feca57; }

/* Icon wrapper */
.icon-wrapper {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    position: relative;
    z-index: 2;
    font-size: 2.2rem;
}

.icon-wrapper.total {
    background: linear-gradient(135deg, #f093fb, #f5576c);
    box-shadow: 0 8px 25px rgba(240, 147, 251, 0.35);
    color: white;
}

.icon-wrapper.male {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    box-shadow: 0 8px 25px rgba(79, 172, 254, 0.35);
    color: white;
}

.icon-wrapper.female {
    background: linear-gradient(135deg, #ff6a88, #ff99ac);
    box-shadow: 0 8px 25px rgba(255, 106, 136, 0.35);
    color: white;
}

.icon-wrapper.dusun {
    background: linear-gradient(135deg, #feca57, #ff9ff3);
    box-shadow: 0 8px 25px rgba(254, 202, 87, 0.35);
    color: white;
}

/* Title & number (sekarang center otomatis) */
.stat-card-infografis h6 {
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 1.00 rem;
    position: relative;
    z-index: 2;
}

.stat-card-infografis .number {
    font-size: 0.90 rem;
    font-weight: 900;
    margin-bottom: 8px;
    line-height: 1.1;
    position: relative;
    z-index: 2;
    color: #000;
}

.stat-card-infografis .label {
    font-size: 0.95rem;
    color: #000;
    font-weight: 600;
    position: relative;
    z-index: 2;
    margin: 0;

    /* bikin ikon + teks rapi di tengah */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* Badge persen */
.percentage-badge {
    position: absolute;
    top: 14px;
    right: 14px;
    padding: 6px 12px;
    border-radius: 18px;
    font-size: 0.75rem;
    font-weight: 800;
    z-index: 3;
    backdrop-filter: blur(6px);
}

.percentage-badge.total   { background: rgba(240, 147, 251, 0.12); color: #000; }
.percentage-badge.male    { background: rgba(79, 172, 254, 0.12);  color: #000; }
.percentage-badge.female  { background: rgba(255, 106, 136, 0.12); color: #000; }
.percentage-badge.dusun   { background: rgba(254, 202, 87, 0.18);  color: #000; }

/* Info box */
.info-box {
    background: white;
    border: 2px solid #0aa07a;
    border-radius: 20px;
    padding: 18px 22px;
    margin-top: 42px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
    text-align: center;
    position: relative;
    z-index: 1;
}

.info-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.info-box i {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #000;
    display: block;
}

.info-box p {
    color: #000;
    margin: 0;
}

/* Button detail */
.btn-detail-infografis {
    position: relative;
    overflow: hidden;
    transition: all 0.35s ease;
    border-radius: 50px;
    padding: 14px 34px;
    font-weight: 800;
    font-size: 1.05rem;
    border: 3px solid #0aa07a;
    background: white;
    color: #374151;
    box-shadow: 0 5px 20px rgba(10, 160, 122, 0.15);
    text-decoration: none;
    display: inline-block;
}

.btn-detail-infografis::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: #0aa07a;
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
    z-index: -1;
}

.btn-detail-infografis:hover::before {
    width: 420px;
    height: 420px;
}

.btn-detail-infografis:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(10, 160, 122, 0.3);
    color: white;
    border-color: #0aa07a;
}

/* ===== MOBILE TUNING ===== */
@media (max-width: 768px) {
    .infografis-section { padding: 55px 0; }
    .infografis-title-custom h2 { font-size: 2rem; }
    .infografis-title-custom .subtitle { font-size: 1rem; }

    .stat-card-infografis {
        padding: 20px 16px;
        border-radius: 18px;
    }

    .icon-wrapper {
        width: 64px;
        height: 64px;
        font-size: 1.9rem;
        margin-bottom: 12px;
    }

    .stat-card-infografis h6 {
        margin-bottom: 8px;
        font-size: 1.05rem;
    }

    .stat-card-infografis .number {
        font-size: 1.7rem;
        margin-bottom: 6px;
    }

    .percentage-badge {
        top: 12px;
        right: 12px;
        padding: 5px 10px;
        font-size: 0.72rem;
    }

    .info-box { margin-top: 30px; }

    .btn-detail-infografis {
        padding: 12px 28px;
        font-size: 1rem;
    }

    .year-dropdown-infografis {
        min-width: 190px;
        font-size: 0.95rem;
    }
}
</style>

<section class="infografis-section" id="infografis-penduduk">
    <div class="container position-relative">
        <!-- Title -->
        <div class="infografis-title-custom" data-aos="fade-up">
            <h2>Infografis Penduduk</h2>
            <p class="subtitle">Statistik dan Demografi Penduduk Desa</p>
        </div>

        <!-- Year Selector Dropdown -->
        <div class="text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="year-selector-infografis">
                <select class="year-dropdown-infografis" id="yearSelectorInfografis" onchange="changeYearInfografis(this.value)">
                    <?php foreach ($tahunList as $t): ?>
                        <option value="<?= $t ?>" <?= $t == $tahun ? 'selected' : '' ?>>
                            Tahun <?= $t ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <!-- Total Penduduk -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card-infografis total">
                    <span class="percentage-badge total">100%</span>
                    <div class="icon-wrapper total">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6>Total Penduduk</h6>
                    <div class="number">
                        <?= number_format($ringkas['total_penduduk'], 0, ',', '.') ?>
                    </div>
                    <p class="label">
                        <i class="fas fa-user"></i> Jiwa
                    </p>
                </div>
            </div>

            <!-- Laki-Laki -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card-infografis male">
                    <?php 
                    $persen_laki = $ringkas['total_penduduk'] > 0 ? 
                        round(($ringkas['laki'] / $ringkas['total_penduduk']) * 100, 1) : 0;
                    ?>
                    <span class="percentage-badge male"><?= $persen_laki ?>%</span>
                    <div class="icon-wrapper male">
                        <i class="fas fa-mars"></i>
                    </div>
                    <h6>Laki-Laki</h6>
                    <div class="number">
                        <?= number_format($ringkas['laki'], 0, ',', '.') ?>
                    </div>
                    <p class="label">
                        <i class="fas fa-male"></i> Jiwa
                    </p>
                </div>
            </div>

            <!-- Perempuan -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card-infografis female">
                    <?php 
                    $persen_perempuan = $ringkas['total_penduduk'] > 0 ? 
                        round(($ringkas['perempuan'] / $ringkas['total_penduduk']) * 100, 1) : 0;
                    ?>
                    <span class="percentage-badge female"><?= $persen_perempuan ?>%</span>
                    <div class="icon-wrapper female">
                        <i class="fas fa-venus"></i>
                    </div>
                    <h6>Perempuan</h6>
                    <div class="number">
                        <?= number_format($ringkas['perempuan'], 0, ',', '.') ?>
                    </div>
                    <p class="label">
                        <i class="fas fa-female"></i> Jiwa
                    </p>
                </div>
            </div>

            <!-- Jumlah Dusun -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="stat-card-infografis dusun">
                    <span class="percentage-badge dusun">100%</span>
                    <div class="icon-wrapper dusun">
                        <i class="fas fa-home"></i>
                    </div>
                    <h6>Jumlah Dusun</h6>
                    <div class="number">6</div>
                    <p class="label">
                        <i class="fas fa-map-marker-alt"></i> Dusun
                    </p>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="600">
            <div class="col-lg-8">
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <p>Data penduduk diperbarui secara berkala untuk akurasi informasi</p>
                </div>
            </div>
        </div>

        <!-- Tombol Detail -->
        <div class="text-center" data-aos="fade-up" data-aos-delay="700">
            <a href="infografis.php?tahun=<?= $tahun ?>"
               id="btnDetailInfografis"
               class="btn-detail-infografis">
                <i class="fas fa-chart-bar me-2"></i>Lihat Detail Lengkap <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
    </div>
</section>

<script>
function changeYearInfografis(tahun) {
    window.location.href = '?tahun=' + tahun;
}
</script>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true
  });
</script>

</body>
</html>

<script>
function changeYearInfografis(tahun) {
    // Tampilkan loading (bisa menggunakan loading overlay yang sama)
    const loadingOverlay = document.getElementById('loadingOverlay');
    if (loadingOverlay) {
        loadingOverlay.classList.add('active');
    }
    
    // Update URL dengan parameter tahun dan reload
    const currentUrl = window.location.href.split('?')[0];
    const newUrl = currentUrl + '?tahun=' + tahun + '#infografis-penduduk';
    
    // Redirect ke URL baru
    window.location.href = newUrl;
}

// Update link detail button saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    const yearSelector = document.getElementById('yearSelectorInfografis');
    const btnDetail = document.getElementById('btnDetailInfografis');
    
    // Update href button detail sesuai tahun yang dipilih
    if (yearSelector && btnDetail) {
        const selectedYear = yearSelector.value;
        btnDetail.href = 'infografis.php?tahun=' + selectedYear;
    }
});
</script>
<?php include 'footer.php'; ?>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Vendor JS Files -->
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<!-- CSS Magnific Popup -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

<!-- JavaScript Magnific Popup -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<script>
	AOS.init();
</script>

<script>
	$(document).ready(function() {
		$('.logo a').magnificPopup({
			type: 'image',
			closeOnContentClick: true,
			closeBtnInside: false,
			fixedContentPos: true,
			mainClass: 'mfp-no-margins mfp-with-zoom', // class to remove default margin from left and right side
			image: {
				verticalFit: true
			},
			zoom: {
				enabled: true,
				duration: 300 // don't foget to change the duration also in CSS
			}
		});
	});
</script>


</body>

</html>