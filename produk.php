<?php
session_start();
include('config/db.php');

// Amankan input slug dari URL
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : 'default';

// Ambil data produk berdasarkan slug
$query = "SELECT * FROM belanja WHERE slug = '$slug'";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    header("Location: belanja.php");
    exit();
}

// Ambil nomor WhatsApp dari database, jika tidak ada gunakan default
$whatsapp_number = !empty($product['kontak_wa']) ? $product['kontak_wa'] : "6282150245843";
if(substr($whatsapp_number, 0, 1) == '0') {
    $whatsapp_number = '62' . substr($whatsapp_number, 1);
}

// Ambil produk lain
$otherProductsQuery = "SELECT * FROM belanja WHERE slug != '$slug' ORDER BY id DESC LIMIT 4";
$otherProductsResult = mysqli_query($conn, $otherProductsQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($product['nama']) ?> - Produk Desa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        #header {
            background-color: rgba(42, 44, 57, 1) !important;
        }

        /* =========================
           MOBILE TUNING (PENTING)
           ========================= */
        @media (max-width: 576px) {
            .container { padding-left: 14px; padding-right: 14px; }
        }

        /* ========== JUDUL "PRODUK LAINNYA" ========== */
        .detail-title-custom {
            position: relative;
            text-align: center;
            margin-bottom: 2rem;
        }

        .detail-title-custom h2 {
            display: inline-block;
            position: relative;
            font-weight: 800;
            padding-bottom: 12px;
            margin-bottom: 0;
            background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .detail-title-custom h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 3px;
            background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
            border-radius: 2px;
            animation: underlineMove 2s ease-in-out infinite;
        }

        @keyframes underlineMove {
            0%, 100% { width: 80%; }
            50% { width: 60%; }
        }

        /* ========== TOMBOL KEMBALI (DIPERKECIL) ========== */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding: 8px 14px;
            background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s ease;
            border-left: 4px solid #0aa07a;
            box-shadow: 0 4px 12px rgba(8, 156, 111, 0.25);
        }
        .back-btn i { font-size: 14px; }
        .back-btn:hover {
            background: linear-gradient(135deg, #0aa07a 0%, #089c6fff 100%);
            color: white;
            transform: translateX(-3px);
            box-shadow: 0 6px 18px rgba(8, 156, 111, 0.35);
        }

        /* ========== PRODUCT CONTAINER ========== */
        .product-container {
            max-width: 1000px;
            margin: 18px auto;
            background: white;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.14);
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }

        /* ========== PRODUCT IMAGE WRAPPER ========== */
        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            cursor: zoom-in;
        }

        .product-image {
            width: 100%;
            height: 520px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        @media (max-width: 576px) {
            .product-image { height: 360px; }
        }

        .product-image:hover { transform: scale(1.05); }

        /* ========== BADGE PRODUK UNGGULAN & STOK (DIPERKECIL) ========== */
        .product-badge-detail {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            color: white;
            z-index: 5;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .stock-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            color: white;
            z-index: 5;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .stock-tersedia { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .stock-terbatas { background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); }
        .stock-preorder  { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        .stock-habis     { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }

        /* ========== PRODUCT INFO ========== */
        .product-info { padding: 26px; }
        @media (max-width: 576px) { .product-info { padding: 18px; } }

        .product-title {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 10px;
            color: #2c3e50;
            line-height: 1.15;
        }
        @media (max-width: 576px) { .product-title { font-size: 22px; } }

        .product-price {
            font-size: 26px;
            font-weight: 900;
            color: #28a745;
            margin: 10px 0 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .product-price i { font-size: 22px; }
        @media (max-width: 576px) {
            .product-price { font-size: 22px; margin: 8px 0 12px; }
            .product-price i { font-size: 18px; }
        }

        .divider { border-top: 2px solid #e9ecef; margin: 18px 0; }

        .product-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin: 10px 0 12px;
        }
        @media (max-width: 576px) { .product-features { grid-template-columns: 1fr; } }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 3px solid #28a745;
            font-weight: 600;
        }
        .feature-item i { color: #28a745; font-size: 18px; }

        .product-description {
            color: #555;
            line-height: 1.75;
            margin-bottom: 18px;
            padding: 16px;
            background: #f8f9fa;
            border-radius: 14px;
            border-left: 4px solid #28a745;
        }

        .seller-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 18px;
            border-radius: 16px;
            margin-top: 16px;
            border: 2px solid #dee2e6;
        }
        .seller-info h5 { color: #2c3e50; font-weight: 900; margin-bottom: 14px; }
        .seller-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #495057;
            font-weight: 600;
        }
        .seller-info-item i { color: #28a745; font-size: 16px; width: 22px; }

        .whatsapp-btn {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            font-weight: 900;
            border: none;
            padding: 12px 22px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 14px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.35);
        }
        .whatsapp-btn i { margin-right: 10px; font-size: 20px; }
        .whatsapp-btn:hover {
            background: linear-gradient(135deg, #128C7E 0%, #075E54 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.5);
        }
        .whatsapp-btn:disabled { background: #6c757d; cursor: not-allowed; opacity: 0.6; }

        /* =========================
           PRODUK LAINNYA (2 kolom mobile + gaya seperti beranda)
           ========================= */
        .other-products-section {
            margin-top: 46px;
            padding-top: 26px;
            border-top: 3px solid #e9ecef;
        }

        .other-product-card {
            border-radius: 22px !important;
            overflow: hidden;
            border: 1px solid #eef0f2;
            background: #fff;
            transition: all 0.35s ease;
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }
        .other-product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 34px rgba(0,0,0,0.16) !important;
        }

        .other-product-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 210px;
            border-radius: 22px 22px 0 0 !important;
        }
        @media (max-width: 576px) {
            .other-product-img-wrapper { height: 160px; }
        }

        .other-product-img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transition: transform 0.45s ease;
        }
        .other-product-card:hover .other-product-img { transform: scale(1.08); }

        .other-product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.55) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .other-product-card:hover .other-product-overlay { opacity: 1; }

        /* Badge harga (WAJIB ORANGE + PUTIH) */
        .other-price-badge {
            position: absolute;
            top: 10px;
            right: 10px;

            /* BALIK KE ORANGE + TEKS PUTIH */
            background: linear-gradient(135deg, #ffc107 0%, #ec9109ff 100%);
            color: #ffffff;

            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 900;
            z-index: 5;
            box-shadow: 0 4px 12px rgba(0,0,0,0.22);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .other-product-card .card-body { padding: 14px 14px 10px; }

        .other-product-card .card-title {
            color: #2a2c39;
            font-weight: 900;
            font-size: 15px;
            margin-bottom: 8px;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 36px;
        }

        .other-product-description {
            color: #6c757d;
            font-size: 12.5px;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 10px;
            min-height: 34px;
        }

        /* Footer: tambahkan overflow hidden supaya tombol tidak terlihat "keluar" dari lengkung */
        .other-product-card .card-footer {
            background: white;
            border-top: 2px solid #f0f0f0;
            padding: 10px 14px 12px;
            border-radius: 0 0 22px 22px;

            /* FIX UTAMA */
            overflow: hidden;
        }

        .other-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
        }

        .other-footer-price {
            color: #089c6fff;
            font-weight: 900;
            font-size: 15px;
            white-space: nowrap;
        }

        /* Tombol detail: diperkecil dan tidak "nempel" ke sudut */
        .btn-lihat-detail {
            background: linear-gradient(135deg, #089c6fff 0%, #0aa07a 100%);
            color: white;
            border: none;

            /* lebih kecil & aman */
            padding: 6px 10px;
            border-radius: 10px;
            line-height: 1;

            font-weight: 800;
            font-size: 12px;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;

            /* FIX tambahan supaya tidak mepet kanan */
            margin-right: 2px;
            flex: 0 0 auto;
        }
        .btn-lihat-detail i { font-size: 12px; }
        .btn-lihat-detail:hover {
            background: linear-gradient(135deg, #0aa07a 0%, #089c6fff 100%);
            transform: translateX(2px);
            box-shadow: 0 3px 10px rgba(8, 156, 111, 0.35);
        }

        @media (max-width: 576px) {
            .btn-lihat-detail { padding: 6px 9px; border-radius: 10px; }
            .other-product-card .card-footer { padding: 10px 12px 12px; }
        }

        /* Paksa grid 2 kolom di mobile */
        @media (max-width: 576px) {
            .other-products-section .row > * {
                width: 50% !important;
            }
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>

<body>
<?php include 'header.php'; ?>

<div class="container" style="margin-top: 100px;">
    <a href="belanja.php" class="back-btn" data-aos="fade-right">
        <i class="fas fa-arrow-left"></i> Kembali ke Produk
    </a>

    <div class="product-container" data-aos="zoom-in">
        <div class="product-image-wrapper">
            <img src="uploads/belanja/<?= htmlspecialchars($product['image']) ?>"
                 alt="<?= htmlspecialchars($product['nama']) ?>"
                 class="product-image" />

            <?php
            $stock_status = $product['ketersediaan_stok'] ?? 'Stok Tersedia';
            $badge_class = 'stock-tersedia';

            if($stock_status == 'Stok Terbatas') {
                $badge_class = 'stock-terbatas';
            } elseif($stock_status == 'Pre-Order') {
                $badge_class = 'stock-preorder';
            } elseif($stock_status == 'Habis') {
                $badge_class = 'stock-habis';
            }
            ?>

            <span class="stock-badge <?= $badge_class ?>">
                <i class="fas fa-box"></i><?= htmlspecialchars($stock_status) ?>
            </span>

            <span class="product-badge-detail">
                <i class="fas fa-certificate"></i>Produk Unggulan
            </span>
        </div>

        <div class="product-info">
            <h1 class="product-title">
                <i class="fas fa-box-open me-2 text-success"></i><?= htmlspecialchars($product['nama']) ?>
            </h1>

            <div class="product-price">
                <i class="fas fa-tags"></i>
                Rp <?= number_format($product['harga'], 0, ',', '.') ?>
            </div>

            <div class="product-features">
                <div class="feature-item">
                    <i class="fas fa-check-circle"></i><span>Kualitas Terjamin</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-shipping-fast"></i><span>Siap Dikirim</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-handshake"></i><span>Produk Lokal</span>
                </div>
            </div>

            <div class="divider"></div>

            <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-success"></i>Deskripsi Produk</h5>
            <div class="product-description">
                <?= nl2br(htmlspecialchars($product['deskripsi'])) ?>
            </div>

            <div class="seller-info">
                <h5><i class="fas fa-store me-2"></i>Informasi Penjual</h5>

                <?php if(!empty($product['nama_penjual'])): ?>
                    <div class="seller-info-item">
                        <i class="fas fa-user-tie"></i>
                        <span><strong>Penjual:</strong> <?= htmlspecialchars($product['nama_penjual']) ?></span>
                    </div>
                <?php endif; ?>

                <div class="seller-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><strong>Lokasi:</strong> <?= htmlspecialchars($product['lokasi_penjual'] ?? 'Desa Pancaroba') ?></span>
                </div>

                <div class="seller-info-item">
                    <i class="fas fa-boxes"></i>
                    <span><strong>Ketersediaan:</strong> <?= htmlspecialchars($stock_status) ?></span>
                </div>

                <?php if(!empty($product['kontak_wa'])): ?>
                    <div class="seller-info-item">
                        <i class="fas fa-phone-alt"></i>
                        <span><strong>Kontak:</strong> Hubungi via WhatsApp</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($stock_status != 'Habis' && !empty($product['kontak_wa'])): ?>
                <button class="whatsapp-btn" id="hubungiPenjualBtn">
                    <i class="fab fa-whatsapp"></i> Hubungi Penjual Sekarang
                </button>
            <?php elseif($stock_status == 'Habis'): ?>
                <button class="whatsapp-btn" disabled>
                    <i class="fas fa-times-circle"></i> Stok Habis
                </button>
            <?php else: ?>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Kontak penjual belum tersedia. Silakan hubungi admin desa untuk informasi lebih lanjut.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Produk Lainnya -->
    <section class="other-products-section">
        <div class="detail-title-custom" data-aos="fade-up">
            <h2>Produk Lainnya</h2>
            <p class="text-muted mt-3">Temukan produk unggulan lainnya dari Desa Pancaroba</p>
        </div>

        <div class="row g-3">
            <?php
            if(mysqli_num_rows($otherProductsResult) > 0) {
                $delay = 0;
                while($otherProduct = mysqli_fetch_assoc($otherProductsResult)) {
                    $image_path = !empty($otherProduct['image'])
                        ? 'uploads/belanja/'.$otherProduct['image']
                        : 'https://picsum.photos/seed/'.$otherProduct['id'].'/400/300';

                    $price = number_format($otherProduct['harga'], 0, ',', '.');
                    $short_desc = strlen($otherProduct['deskripsi']) > 60 ? substr($otherProduct['deskripsi'], 0, 60) . '...' : $otherProduct['deskripsi'];
                    $delay += 100;
            ?>
                <div class="col-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                    <a href="produk.php?slug=<?= htmlspecialchars($otherProduct['slug']) ?>" class="text-decoration-none">
                        <div class="card other-product-card h-100">
                            <div class="other-product-img-wrapper">
                                <img src="<?= $image_path ?>" class="other-product-img" alt="<?= htmlspecialchars($otherProduct['nama']) ?>">
                                <div class="other-product-overlay"></div>

                                <!-- Badge ORANGE + PUTIH -->
                                <span class="other-price-badge">
                                    <i class="fas fa-tag"></i>Rp <?= $price ?>
                                </span>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($otherProduct['nama']) ?></h5>
                                <p class="other-product-description"><?= htmlspecialchars($short_desc) ?></p>
                            </div>

                            <div class="card-footer">
                                <div class="other-footer-row">
                                    <span class="other-footer-price">Rp <?= $price ?></span>
                                    <span class="btn-lihat-detail">
                                        <i class="fas fa-eye"></i>Detail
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
                        <h4 class="text-muted">Belum ada produk lain tersedia</h4>
                        <p class="text-muted">Produk lainnya akan segera hadir</p>
                      </div>';
            }
            ?>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<script>
AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
});

// WhatsApp button
const hubungiPenjualBtn = document.getElementById('hubungiPenjualBtn');
if (hubungiPenjualBtn) {
    const productName = <?= json_encode($product['nama']) ?>;
    const sellerName = <?= json_encode($product['nama_penjual'] ?? 'Penjual') ?>;
    const phoneNumber = "<?= $whatsapp_number ?>";

    hubungiPenjualBtn.addEventListener('click', function() {
        const message = encodeURIComponent(
            `Halo ${sellerName}, saya tertarik dengan produk *${productName}* di website Desa Pancaroba.\n\nLink produk: ${window.location.href}\n\nApakah produk ini masih tersedia?`
        );
        window.open(`https://wa.me/${phoneNumber}?text=${message}`, '_blank');
    });
}

// Zoom image modal
const productImage = document.querySelector('.product-image');
if (productImage) {
    productImage.addEventListener('click', function() {
        const modal = document.createElement('div');
        modal.className = 'modal fade show';
        modal.style.display = 'block';
        modal.style.backgroundColor = 'rgba(0,0,0,0.9)';
        modal.innerHTML = `
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body text-center p-0">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.closest('.modal').remove()"></button>
                        <img src="${this.src}" class="img-fluid" alt="Product" style="max-height: 90vh; cursor: zoom-out;">
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal || e.target.tagName === 'IMG') modal.remove();
        });
    });
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>
