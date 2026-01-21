<?php
session_start();
include('config/db.php');

// Fungsi untuk mendapatkan IP user
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Simpan komentar baru jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nama"], $_POST["isi"], $_GET["id"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $isi = mysqli_real_escape_string($conn, $_POST["isi"]);
    $berita_id = intval($_GET["id"]);

    // Ambil IP user
    $ip = getUserIP();

    // Default lokasi
    $lokasi = 'Tidak diketahui';

    // Ambil lokasi dengan timeout singkat
    $context = stream_context_create([
        'http' => [
            'timeout' => 2
        ]
    ]);

    $lokasi_json = @file_get_contents("http://ip-api.com/json/$ip", false, $context);
    if ($lokasi_json !== false) {
        $lokasi_data = json_decode($lokasi_json, true);
        if (isset($lokasi_data['city']) && $lokasi_data['city']) {
            $lokasi = $lokasi_data['city'];
        }
    }

    // Simpan komentar (prepared statement)
    $stmt = mysqli_prepare($conn, "INSERT INTO komentar (berita_id, nama, isi, lokasi) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $berita_id, $nama, $isi, $lokasi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Redirect PRG
    $slug_redirect = isset($_GET['slug']) ? $_GET['slug'] : '';
    header("Location: " . $_SERVER['PHP_SELF'] . "?slug=" . urlencode($slug_redirect) . "&id=" . $berita_id . "#comments");
    exit();
}

// Ambil berita berdasarkan slug
if (isset($_GET['slug'])) {
    $slug = mysqli_real_escape_string($conn, $_GET['slug']);
    $query = "SELECT * FROM berita WHERE slug = '$slug' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $berita = mysqli_fetch_assoc($result);

    if (!$berita) {
        header("Location: berita.php");
        exit();
    }

    // Ambil komentar berita ini
    $berita_id = (int)$berita['id'];
    $komentar_list = [];
    $result_komentar = mysqli_query($conn, "SELECT * FROM komentar WHERE berita_id = $berita_id ORDER BY created_at DESC");
    while ($row = mysqli_fetch_assoc($result_komentar)) {
        $komentar_list[] = $row;
    }

    // Ambil berita lainnya
    $berita_lainnya = [];
    $result_lainnya = mysqli_query($conn, "SELECT * FROM berita WHERE slug != '$slug' ORDER BY created_at DESC LIMIT 5");
    while ($row = mysqli_fetch_assoc($result_lainnya)) {
        $berita_lainnya[] = $row;
    }
} else {
    header("Location: berita.php");
    exit();
}

// ==================== AMBIL BANNER DARI DATABASE ====================
$query_banner = "SELECT * FROM site_banners WHERE is_active = 1 ORDER BY id ASC";
$result_banner = mysqli_query($conn, $query_banner);
$banners = mysqli_fetch_all($result_banner, MYSQLI_ASSOC);
?>

<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
/* ==================== BANNER BARU (SAMA SEPERTI LISTING/SOTK) ==================== */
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

  /* Overlay mobile dimatikan biar tidak gelap */
  .mobile-banner-card::before {
    display: none !important;
  }
}

@media (max-width: 480px) {
  .mobile-banner-card { height: 220px; }
}

/* ==================== Modern Article Styling ==================== */
.article-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 0;
    margin-bottom: 40px;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 16px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

.meta-item i {
    font-size: 1rem;
}

.article-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 30px;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.article-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
}

.article-image {
    width: 100%;
    height: 500px;
    object-fit: cover;
}

.article-content {
    padding: 40px;
}

.article-content h1 {
    color: #2d3748;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.article-content p {
    color: #4a5568;
    font-size: 1.1rem;
    line-height: 1.8;
    text-align: justify;
}

/* Comment Section Styling */
.comment-section {
    background: white;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.comment-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 3px solid #667eea;
}

.comment-header i {
    font-size: 1.5rem;
    color: #3d9bedff;
}

.comment-header h4 {
    margin: 0;
    color: #2d3748;
    font-weight: 700;
}

.comment-form {
    background: #f7fafc;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 30px;
    border: 2px dashed #e2e8f0;
}

.comment-form .form-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.comment-form .form-control {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.comment-form .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.comment-form textarea {
    min-height: 120px;
    resize: vertical;
}

.btn-submit-comment {
    background: linear-gradient(135deg, #3d9bedff 0%, #2ea3a9ff 100%);
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-submit-comment:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.comment-item {
    background: white;
    border: 2px solid #e2e8f0;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.comment-item:hover {
    border-color: #667eea;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.comment-author {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.author-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3d9bedff 0%, #2ea3a9ff 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
}

.author-info strong {
    color: #2d3748;
    font-size: 1.1rem;
    display: block;
}

.comment-meta {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 5px;
}

.comment-meta small {
    color: #718096;
    display: flex;
    align-items: center;
    gap: 5px;
}

.comment-text {
    color: #4a5568;
    line-height: 1.7;
    margin-top: 15px;
    padding-left: 57px;
}

.empty-comments {
    text-align: center;
    padding: 60px 20px;
    color: #a0aec0;
}

.empty-comments i {
    font-size: 4rem;
    margin-bottom: 15px;
    opacity: 0.3;
}

/* Sidebar Styling */
.sidebar-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 100px;
}

.sidebar-header {
    background: linear-gradient(135deg, #3d9bedff 0%, #2ea3a9ff 100%);
    color: white;
    padding: 20px 25px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar-content {
    padding: 20px;
}

.related-article {
    display: flex;
    gap: 15px;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.related-article:hover {
    background: #f7fafc;
    border-color: #3d9bedff;
    transform: translateX(5px);
}

.related-article img {
    width: 90px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.related-info {
    flex: 1;
}

.related-info a {
    text-decoration: none;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.related-info a:hover {
    color: #3d9bedff;
}

.related-info small {
    color: #718096;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 5px;
}

/* Responsive */
@media (max-width: 768px) {
    .article-image { height: 300px; }
    .article-content { padding: 25px; }
    .article-content h1 { font-size: 1.8rem; }
    .comment-section { padding: 25px; }
    .comment-form { padding: 20px; }
    .sidebar-card { position: relative; top: 0; margin-top: 30px; }
}
</style>

<!-- ==================== HERO SECTION (BANNER) ==================== -->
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
    <div class="row">
        <!-- Konten Utama -->
        <div class="col-lg-8">
            <!-- Article Card -->
            <div class="article-card">
                <img src="uploads/berita/<?= htmlspecialchars($berita['image']) ?>"
                     class="article-image"
                     alt="<?= htmlspecialchars($berita['nama']) ?>">
                <div class="article-content">
                    <h1><?= htmlspecialchars($berita['nama']) ?></h1>

                    <div class="article-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span><?= date('d M Y', strtotime($berita['created_at'])) ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span><?= date('H:i', strtotime($berita['created_at'])) ?> WIB</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span>Dibaca</span>
                        </div>
                    </div>

                    <hr style="margin: 25px 0; border-color: #e2e8f0;">
                    <p><?= nl2br(htmlspecialchars($berita['deskripsi'])) ?></p>
                </div>
            </div>

            <!-- Comment Section -->
            <div class="comment-section" id="comments">
                <div class="comment-header">
                    <i class="fas fa-comments"></i>
                    <h4>Komentar (<?= count($komentar_list) ?>)</h4>
                </div>

                <form action="berita-detail.php?slug=<?= urlencode($_GET['slug']); ?>&id=<?= (int)$berita['id']; ?>"
                      method="POST"
                      class="comment-form"
                      id="commentForm">

                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="fas fa-user"></i> Nama Anda
                        </label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label">
                            <i class="fas fa-comment-dots"></i> Komentar Anda
                        </label>
                        <textarea name="isi" id="isi" class="form-control" placeholder="Tulis komentar Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-submit-comment">
                        <i class="fas fa-paper-plane"></i> Kirim Komentar
                    </button>
                </form>

                <div class="comments-list">
                    <?php if (count($komentar_list) > 0): ?>
                        <?php foreach ($komentar_list as $komentar): ?>
                            <div class="comment-item">
                                <div class="comment-author">
                                    <div class="author-avatar">
                                        <?= strtoupper(substr($komentar['nama'], 0, 1)) ?>
                                    </div>
                                    <div class="author-info">
                                        <strong><?= htmlspecialchars($komentar['nama']) ?></strong>
                                        <div class="comment-meta">
                                            <small>
                                                <i class="fas fa-clock"></i>
                                                <?= date('d M Y, H:i', strtotime($komentar['created_at'])) ?>
                                            </small>
                                            <small>
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?= htmlspecialchars($komentar['lokasi']) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <p class="comment-text"><?= nl2br(htmlspecialchars($komentar['isi'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-comments">
                            <i class="fas fa-comments"></i>
                            <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Berita Lainnya -->
        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-header">
                    <i class="fas fa-newspaper"></i>
                    Berita Lainnya
                </div>

                <div class="sidebar-content">
                    <?php foreach ($berita_lainnya as $lain): ?>
                        <div class="related-article">
                            <img src="uploads/berita/<?= htmlspecialchars($lain['image']) ?>"
                                 alt="<?= htmlspecialchars($lain['nama']) ?>">
                            <div class="related-info">
                                <a href="berita-detail.php?slug=<?= urlencode($lain['slug']) ?>&id=<?= (int)$lain['id'] ?>">
                                    <?= htmlspecialchars($lain['nama']) ?>
                                </a>
                                <small>
                                    <i class="fas fa-calendar"></i>
                                    <?= date('d M Y', strtotime($lain['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>
</main>

<script>
// Auto scroll ke komentar jika ada hash #comments
window.addEventListener('load', function() {
    if (window.location.hash === '#comments') {
        const el = document.getElementById('comments');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
    }
});
</script>

<?php include 'footer.php'; ?>
