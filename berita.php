<?php
session_start();
include('config/db.php');

/* ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ==================== */
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);
?>

<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
/* ==================== BANNER BARU (SAMA SEPERTI LISTING) ==================== */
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

/* Overlay dimatikan biar tidak gelap */
.hero-slide::before { display: none !important; }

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

  /* Overlay mobile dimatikan biar tidak gelap */
  .mobile-banner-card::before { display: none !important; }
}

@media (max-width: 480px) {
  .mobile-banner-card { height: 220px; }
}

/* ==================== TITLE HALAMAN BERITA ==================== */
.berita-page-title {
  position: relative;
  text-align: center;
  margin-bottom: 3rem;
}

.berita-page-title h2 {
  display: inline-block;
  position: relative;
  font-weight: 800;
  padding-bottom: 15px;
  margin-bottom: 0;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.berita-page-title h2::after {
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

/* ==================== CARD BERITA (MULUS, TANPA SUDUT KOTAK DI DALAM) ==================== */
.news-card{
  border-radius: 18px;
  overflow: hidden;                 /* KUNCI: semua isi ikut melengkung */
  background: #fff;
  border: 1.5px solid rgba(10,160,122,0.16);
  box-shadow: 0 10px 26px rgba(0,0,0,0.08);
  transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
  cursor: pointer;
}

.news-card:hover{
  transform: translateY(-6px);
  border-color: rgba(10,160,122,0.30);
  box-shadow: 0 18px 40px rgba(0,0,0,0.15);
}

/* Wrapper gambar (tanpa radius; ikut radius card karena overflow hidden) */
.news-img-wrapper{
  position: relative;
  overflow: hidden;
  height: 250px;
}

.news-card img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .35s ease;
}

.news-card:hover img{ transform: scale(1.06); }

.news-overlay{
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.55) 100%);
  opacity: .12;
  transition: opacity .25s ease;
}
.news-card:hover .news-overlay{ opacity: .28; }

/* Badge tanggal */
.news-date-badge-new{
  position: absolute;
  top: 12px;
  right: 12px;
  padding: 7px 12px;
  border-radius: 999px;
  font-size: 11.5px;
  font-weight: 800;
  z-index: 5;
  background: rgba(255,255,255,0.92);
  border: 1px solid rgba(17,24,39,0.08);
  box-shadow: 0 8px 18px rgba(0,0,0,0.14);
  backdrop-filter: blur(10px);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #111827;
}

/* Body */
.news-card .card-body{
  padding: 14px 14px 14px;
}

.news-card .card-title{
  color: #111827;
  font-weight: 900;
  line-height: 1.25;
  margin-bottom: 8px;

  display: -webkit-box;
  -webkit-line-clamp: 3;     /* 3 baris biar judul kebaca */
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.news-card:hover .card-title{ color: #089c6f; }

.news-card .card-text{
  color: #000 !important;
  line-height: 1.5;
  margin-bottom: 10px;

  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.news-info-footer{
  border-top: 1px solid rgba(17,24,39,0.10);
  padding-top: 12px;
}

.btn-baca-news{
  width: 100%;
  border-radius: 14px;
  padding: 10px 12px;
  font-weight: 900;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  border: none;
  color: #fff;
  transition: transform .2s ease, box-shadow .2s ease;
}

.btn-baca-news:hover{
  transform: translateY(-2px);
  box-shadow: 0 12px 22px rgba(8,156,111,0.28);
}

/* ==================== MOBILE 2 KOLOM (RINGKAS) ==================== */
@media (max-width: 768px) {
  .news-img-wrapper { height: 155px; }
  .news-card .card-body { padding: 12px; }

  .news-card .card-title {
    font-size: .95rem;
    -webkit-line-clamp: 3;
  }

  .news-card .card-text {
    font-size: .78rem;
    -webkit-line-clamp: 1; /* ringkas supaya tidak kepanjangan */
  }

  .btn-baca-news {
    font-size: .85rem;
    padding: 9px 10px;
    border-radius: 12px;
  }
}

@media (max-width: 390px) {
  .news-img-wrapper { height: 145px; }
  .news-card .card-title { font-size: .92rem; }
  .btn-baca-news { font-size: .80rem; }
}

/* Widget pengaduan */
.pengaduan-widget {
  position: fixed;
  bottom: 25px;
  right: 25px;
  z-index: 9999;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
}
.pengaduan-widget:hover { background-color: #c82333; }
</style>

<!-- ==================== HERO SECTION (BANNER BARU) ==================== -->
<section id="hero">

  <!-- Desktop -->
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

  <!-- Mobile -->
  <div class="mobile-banner-scroll">
    <div class="mobile-banner-wrapper" id="mobileSlider">
      <?php
      if (!empty($banners)) {
        foreach ($banners as $banner) {
          $banner_url = htmlspecialchars($banner['banner_path']);
      ?>
        <div class="mobile-banner-card" style="background-image: url('<?= $banner_url; ?>');"></div>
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

<main class="container my-5">
  <div class="berita-page-title mb-5" data-aos="fade-up">
    <h2>Berita Terkini</h2>
    <p class="text-muted mt-3">Temukan berita dan informasi terkini dari Desa Pancaroba</p>
  </div>

  <!-- MOBILE: 2 kolom | DESKTOP: 3 kolom -->
  <div class="row row-cols-2 row-cols-md-3 g-3 g-md-4">
    <?php
    $query = "SELECT id, nama, slug, image, deskripsi, created_at FROM berita ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
      $delay = 0;
      while ($row = mysqli_fetch_assoc($result)) {
        $judul = htmlspecialchars($row['nama']);
        $slug  = htmlspecialchars($row['slug']);
        $id    = (int)$row['id'];

        $image = !empty($row['image'])
          ? 'uploads/berita/' . $row['image']
          : 'https://picsum.photos/seed/' . $row['id'] . '/400/250';

        // Deskripsi dipotong aman (pakai mb_substr biar tidak rusak karakter)
        $plain = strip_tags($row['deskripsi']);
        $deskripsi = mb_substr($plain, 0, 120) . '...';

        $tanggal = date('d M Y', strtotime($row['created_at']));
        $delay += 80;
    ?>
      <div class="col" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
        <div class="card news-card h-100">
          <div class="news-img-wrapper">
            <img src="<?= $image ?>" class="card-img-top" alt="<?= $judul ?>">
            <div class="news-overlay"></div>

            <span class="news-date-badge-new">
              <i class="far fa-calendar-alt"></i><?= $tanggal ?>
            </span>
          </div>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-2"><?= $judul ?></h5>
            <p class="card-text small flex-grow-1"><?= htmlspecialchars($deskripsi) ?></p>

            <div class="news-info-footer mt-auto">
              <a href="berita-detail.php?slug=<?= urlencode($slug) ?>&id=<?= $id ?>"
                 class="btn btn-primary btn-sm btn-baca-news">
                <i class="fas fa-book-reader me-2"></i>Baca Selengkapnya
                <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php
      }
    } else {
      echo '<div class="col-12">
              <div class="alert alert-info text-center py-5" role="alert">
                <i class="fas fa-info-circle fa-3x mb-3"></i>
                <h4>Tidak ada berita untuk ditampilkan</h4>
                <p class="mb-0">Berita akan segera ditambahkan.</p>
              </div>
            </div>';
    }
    ?>
  </div>
</main>

<!-- AOS Library -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>

<script src="script.js"></script>

<script>
AOS.init({
  duration: 800,
  easing: 'ease-in-out',
  once: true,
  offset: 100
});

// Klik card untuk redirect (kecuali klik tombol)
document.addEventListener('DOMContentLoaded', function() {
  const newsCards = document.querySelectorAll('.news-card');
  newsCards.forEach(card => {
    card.addEventListener('click', function(e) {
      if (!e.target.closest('.btn-baca-news')) {
        const link = this.querySelector('.btn-baca-news');
        if (link) window.location.href = link.href;
      }
    });
  });
});
</script>

</body>
</html>
