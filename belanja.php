<?php
session_start();
include('config/db.php');

// ==================== AMBIL SEMUA BANNER AKTIF DARI DATABASE ====================
$query_banner  = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners       = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);
?>
<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
/* ==================== BANNER ==================== */
#hero{
  position: relative;
  width: 100%;
  background: #f8f9fa;
  overflow: hidden;
}
.hero-slider-container{
  position: relative;
  width: 100%;
  height: 600px;
  overflow: hidden;
}
.hero-slide{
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
.hero-slide.active{ left: 0; }
.hero-slide.prev{ left: -100%; }
.hero-slide::before{ display:none; }

.mobile-banner-scroll{ display:none; }
@media (max-width: 768px){
  .hero-slider-container{ display:none !important; }
  #hero{ padding: 15px 0; }

  .mobile-banner-scroll{
    display:block;
    width:100%;
    overflow:hidden;
    position:relative;
    padding:0 15px;
  }
  .mobile-banner-wrapper{
    display:flex;
    transition: transform .8s ease-in-out;
    gap:15px;
  }
  .mobile-banner-card{
    flex: 0 0 100%;
    min-width: 100%;
    height: 250px;
    border-radius: 15px;
    overflow:hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,.15);
    background-size: cover;
    background-position: center;
    position: relative;
  }
  .mobile-banner-card::before{ display:none; }
}
@media (max-width: 480px){
  .mobile-banner-card{ height:220px; }
}

/* ==================== JUDUL ==================== */
.belanja-title-custom{
  position:relative;
  text-align:center;
  margin-bottom:3rem;
  margin-top:2rem;
}
.belanja-title-custom h2{
  display:inline-block;
  position:relative;
  font-weight:bold;
  padding-bottom:15px;
  margin-bottom:0;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.belanja-title-custom h2::after{
  content:'';
  position:absolute;
  bottom:0;
  left:50%;
  transform:translateX(-50%);
  width:80%;
  height:3px;
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
  border-radius:2px;
  animation: underlineMove 2s ease-in-out infinite;
}
@keyframes underlineMove{
  0%,100%{ width:80%; }
  50%{ width:60%; }
}

/* ==================== GRID (MOBILE 2 KOLOM) ==================== */
@media (max-width: 576px){
  .produk-grid-2col > .col{ width:50% !important; }
}

/* ==================== CARD PRODUK ==================== */
.product-card{
  border-radius: 18px;
  overflow: hidden;                 /* penting: isi tidak keluar dari lengkung */
  border: 1px solid #eef0f2;
  background:#fff;
  box-shadow: 0 8px 18px rgba(0,0,0,.08);
  transition: all .35s ease;
}
.product-card:hover{
  transform: translateY(-8px);
  box-shadow: 0 18px 34px rgba(0,0,0,.16) !important;
}

.product-img-wrapper{
  position:relative;
  overflow:hidden;
  height:250px;
}
@media (max-width: 576px){
  .product-img-wrapper{ height:160px; }
}

.product-img{
  height:100%;
  width:100%;
  object-fit:cover;
  transition: transform .45s ease;
}
.product-card:hover .product-img{ transform: scale(1.08); }

.product-overlay{
  position:absolute;
  inset:0;
  background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,.55) 100%);
  opacity:0;
  transition: opacity .3s ease;
}
.product-card:hover .product-overlay{ opacity:1; }

/* Badge lama dimatikan */
.product-badge, .product-popup{ display:none !important; }

/* ===== BADGE HARGA (ORANGE + PUTIH) kanan atas ===== */
.product-price-badge{
  position:absolute;
  top:10px;
  right:10px;
  background: linear-gradient(135deg, #ffc107 0%, #ec9109ff 100%);
  color:#fff;
  padding:6px 12px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 900;
  z-index: 5;
  box-shadow: 0 4px 12px rgba(0,0,0,.22);
  display:inline-flex;
  align-items:center;
  gap:6px;
  white-space:nowrap;
}
.product-price-badge i{ font-size:12px; }

/* Body */
.product-card .card-body{ padding: 14px 14px 10px; }
.product-title{
  font-size: 15px;
  font-weight: 900;
  color:#2a2c39;
  margin-bottom: 8px;
  line-height: 1.2;
  display:-webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow:hidden;
  min-height: 36px;
}
.product-description{
  color:#6c757d;
  font-size:12.5px;
  line-height:1.45;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
  overflow:hidden;
  margin-bottom:10px;
  min-height:34px;
}

/* Footer */
.product-card .card-footer{
  background:#fff;
  border-top:2px solid #f0f0f0;
  padding: 10px 14px 12px;
  border-radius: 0 0 18px 18px;
  overflow:hidden;
}

/* Row footer (biar tombol ga nempel kanan) */
.product-footer-row{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  width:100%;
  padding-right: 6px;     /* jarak aman kanan */
}

.product-price{
  font-size:15px;
  font-weight:900;
  color:#089c6fff;
  white-space:nowrap;
}

/* Tombol Detail (teks putih + tidak mepet) */
.btn-detail{
  background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%) !important;
  color:#fff !important;
  border:none !important;

  display:inline-flex !important;
  align-items:center !important;
  justify-content:center !important;

  padding: 6px 12px !important;
  border-radius: 12px !important;

  font-weight: 800 !important;
  font-size: 12px !important;
  line-height: 1 !important;
  min-height: 30px;
  white-space: nowrap !important;

  margin-right: 6px !important;   /* ini yang bikin tidak nempel ke sudut */
  flex: 0 0 auto !important;
}
.btn-detail i{
  color:#fff !important;
  font-size: 12px !important;
  line-height:1 !important;
}

/* PENTING: jangan geser ke kanan saat hover/tap (HP suka nganggap hover) */
.btn-detail:hover{
  color:#fff !important;
  transform:none !important;
}

/* Biar card bawah tidak ketutup widget pengaduan */
main.container{
  padding-bottom: 110px;
}

/* EMPTY STATE */
.empty-state{
  text-align:center;
  padding:80px 20px;
}
.empty-state i{
  font-size:100px;
  color:#dee2e6;
  margin-bottom:20px;
}
.empty-state h4{
  color:#6c757d;
  margin-bottom:10px;
}
</style>

<!-- ==================== HERO SECTION - BANNER ==================== -->
<section id="hero">
  <div class="hero-slider-container">
    <?php if (!empty($banners)) {
      $first = true;
      foreach ($banners as $banner) {
        $banner_url = htmlspecialchars($banner['banner_path']);
    ?>
      <div class="hero-slide <?= $first ? 'active' : '' ?>" style="background-image:url('<?= $banner_url; ?>');"></div>
    <?php $first = false; } } else { ?>
      <div class="hero-slide active" style="background-image:url('assets/img/banner/default.jpg');"></div>
    <?php } ?>
  </div>

  <div class="mobile-banner-scroll">
    <div class="mobile-banner-wrapper" id="mobileSlider">
      <?php if (!empty($banners)) {
        foreach ($banners as $banner) {
          $banner_url = htmlspecialchars($banner['banner_path']);
      ?>
        <div class="mobile-banner-card" style="background-image:url('<?= $banner_url; ?>');"></div>
      <?php } } else { ?>
        <div class="mobile-banner-card" style="background-image:url('assets/img/banner/default.jpg');"></div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- ==================== KONTEN BELANJA ==================== -->
<main class="container mb-5" style="margin-top: 100px;">
  <div class="belanja-title-custom" data-aos="fade-up">
    <h2>Produk Unggulan Desa</h2>
    <p class="lead text-muted mt-3">
      Jelajahi beragam produk hasil karya masyarakat Desa Pancaroba, dari kerajinan tangan hingga olahan makanan khas
    </p>
  </div>

  <!-- desktop tetap 4 kolom, mobile dipaksa 2 kolom -->
  <div class="row g-3 produk-grid-2col row-cols-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
    <?php
    $query  = "SELECT * FROM belanja ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
      $delay = 0;
      while ($product = mysqli_fetch_assoc($result)) {
        $image_path = !empty($product['image'])
          ? 'uploads/belanja/' . $product['image']
          : 'https://picsum.photos/seed/' . $product['id'] . '/400/300';

        $price      = number_format($product['harga'], 0, ',', '.');
        $short_desc = strlen($product['deskripsi']) > 80 ? substr($product['deskripsi'], 0, 80) . '...' : $product['deskripsi'];
        $delay += 100;
    ?>
      <div class="col" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
        <a href="produk.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="text-decoration-none">
          <div class="card h-100 product-card">
            <div class="product-img-wrapper">
              <img src="<?= htmlspecialchars($image_path) ?>" class="product-img" alt="<?= htmlspecialchars($product['nama']) ?>">
              <div class="product-overlay"></div>

              <!-- Badge harga kanan atas (orange putih) -->
              <span class="product-price-badge">
                <i class="fas fa-tag"></i> Rp <?= $price ?>
              </span>
            </div>

            <div class="card-body">
              <h5 class="card-title product-title"><?= htmlspecialchars($product['nama']) ?></h5>
              <p class="card-text product-description"><?= htmlspecialchars($short_desc) ?></p>
            </div>

            <div class="card-footer">
              <div class="product-footer-row">
                <span class="product-price">Rp <?= $price ?></span>
                <span class="btn btn-sm btn-detail">
                  <i class="fas fa-eye"></i> Detail
                </span>
              </div>
            </div>

          </div>
        </a>
      </div>
    <?php
      }
    } else {
      echo '<div class="col-12 empty-state">
              <i class="fas fa-box-open"></i>
              <h4 class="text-muted">Belum ada produk tersedia</h4>
              <p class="text-muted">Produk akan segera hadir</p>
            </div>';
    }
    ?>
  </div>
</main>

<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
<script src="script.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Desktop slide
  const slides = document.querySelectorAll(".hero-slide");
  let currentDesktopIndex = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active', 'prev');
      if (i === index) slide.classList.add('active');
      else if (i < index) slide.classList.add('prev');
    });
  }
  if (slides.length > 1) {
    setInterval(() => {
      currentDesktopIndex = (currentDesktopIndex + 1) % slides.length;
      showSlide(currentDesktopIndex);
    }, 6000);
  }

  // Mobile slide
  const mobileSlider = document.getElementById('mobileSlider');
  const mobileCards  = document.querySelectorAll('.mobile-banner-card');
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

  // AOS
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    offset: 100
  });
});
</script>
</body>
</html>
