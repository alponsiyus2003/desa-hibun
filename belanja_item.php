<?php
session_start();
include('config/db.php');
?>
<?php include 'header.php'; ?>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }
    .product-main-image-container {
        width: 100%;
        padding-top: 100%;
        position: relative;
        overflow: hidden;
    }
    .product-main-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .product-image-thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 1px solid #dee2e6;
        cursor: pointer;
    }
    .product-image-thumbnail.active,
    .product-image-thumbnail:hover {
        border-color: #0d6efd;
    }
</style>
<body>

<main class="container mb-5" style="margin-top: 100px;">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold section-title">Produk Unggulan Desa</h2>
        <p class="lead text-muted">Jelajahi beragam produk hasil karya masyarakat Desa Pancaroba, dari kerajinan tangan hingga olahan makanan khas Indonesia.</p>
    </div>
    
<main class="container my-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none"><i class="fa-solid fa-house me-1"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="belanja.php" class="text-decoration-none">Belanja</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0">
                <div class="product-main-image-container rounded">
                    <img id="mainProductImage" src="https://images.pexels.com/photos/9735497/pexels-photo-9735497.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" class="product-main-image" alt="Roti Tawar 1">
                </div>
                <div class="d-flex flex-row justify-content-start mt-3">
                    <img src="https://images.pexels.com/photos/9735497/pexels-photo-9735497.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1" class="rounded me-2 product-image-thumbnail active" alt="Roti Tawar Thumbnail 1">
                    <img src="https://images.pexels.com/photos/17235284/pexels-photo-17235284/free-photo-of-roti.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1" class="rounded me-2 product-image-thumbnail" alt="Roti Tawar Thumbnail 2">
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="fw-bold fs-3" id="productTitle">Roti Tawar</h2>
                <button class="btn btn-outline-danger border-0"><i class="far fa-heart fs-4"></i></button>
            </div>
            <div class="text-warning mb-2 d-flex align-items-center">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                <small class="text-muted ms-1">Penilaian (0)</small>
                <span class="mx-2 text-muted">|</span>
                <i class="fas fa-store me-1 text-muted"></i> <span class="text-muted">Sembako</span>
            </div>
            <h3 class="fw-bold text-dark my-3">Rp10.000</h3>
            <p class="mb-4 text-secondary">
                Roti ini terbuat dari tepung terigu yang difermentasikan dengan ragi (saccharomyces cerevisiae), air dan atau tanpa penambahan bahan makanan lain.
            </p>
            <div class="d-grid gap-2">
                <button class="btn btn-success rounded-pill px-5 py-2" id="hubungiPenjualBtn"><i class="fab fa-whatsapp me-2"></i> Hubungi Penjual</button>
            </div>

            <div class="mt-4 d-flex align-items-center">
                <span class="me-3 text-secondary">Bagikan:</span>
                <a href="#" class="btn btn-light rounded-circle border me-2" id="shareFacebook" target="_blank"><i class="fab fa-facebook-f text-primary"></i></a>
                <a href="#" class="btn btn-light rounded-circle border me-2" id="shareTwitter" target="_blank"><i class="fab fa-twitter text-info"></i></a>
                <a href="#" class="btn btn-light rounded-circle border me-2" id="shareWhatsapp" target="_blank"><i class="fab fa-whatsapp text-success"></i></a>
                <a href="#" class="btn btn-light rounded-circle border me-2"><i class="fas fa-qrcode text-secondary"></i></a>
                <a href="#" class="btn btn-light rounded-circle border"><i class="far fa-copy text-secondary"></i></a>
            </div>
        </div>
    </div>

    <div class="card mt-5 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">ULASAN PEMBELI</h5>
            <hr>
            <p class="text-center text-muted py-4">
                <i class="far fa-comment-dots fa-3x mb-3 d-block"></i>
                Belum ada ulasan untuk produk ini.
            </p>
        </div>
    </div>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN772L6B5rC2k/N" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productTitleElement = document.getElementById('productTitle');
        const productTitle = productTitleElement ? productTitleElement.innerText : document.title;
        const currentUrl = encodeURIComponent(window.location.href);
        const encodedProductTitle = encodeURIComponent(productTitle);

        const facebookShare = document.getElementById('shareFacebook');
        if (facebookShare) {
            facebookShare.href = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
        }

        const twitterShare = document.getElementById('shareTwitter');
        if (twitterShare) {
            twitterShare.href = `https://twitter.com/intent/tweet?text=${encodedProductTitle}&url=${currentUrl}`;
        }

        const whatsappShare = document.getElementById('shareWhatsapp');
        if (whatsappShare) {
            whatsappShare.href = `https://wa.me/?text=${encodedProductTitle}%20${currentUrl}`;
        }

        const mainProductImage = document.getElementById('mainProductImage');
        const thumbnails = document.querySelectorAll('.product-image-thumbnail');

        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                mainProductImage.src = this.src.replace(/w=\d+&h=\d+&dpr=\d+/, 'w=1260&h=750&dpr=2');
                mainProductImage.alt = this.alt.replace('Thumbnail ', '');
            });
        });

        const hubungiPenjualBtn = document.getElementById('hubungiPenjualBtn');
        if (hubungiPenjualBtn) {
            hubungiPenjualBtn.addEventListener('click', function() {
                const phoneNumber = "6281350346834";
                const productUrl = encodeURIComponent(window.location.href);
                const message = encodeURIComponent(`Halo, saya tertarik dengan produk Roti Tawar yang Anda jual di website desa (${productUrl}). Apakah produk ini masih tersedia?`);
                window.open(`https://wa.me/${phoneNumber}?text=${message}`, '_blank');
            });
        }
    });
</script>
<script src="script.js"></script>

<?php include 'footer.php'; ?>
</body>
</html>