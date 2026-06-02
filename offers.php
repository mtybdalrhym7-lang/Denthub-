<?php
include 'includes/config.php';

// Fetch Active Offers (Products with is_recommended or ads with link)
$offers = $pdo->query("SELECT * FROM products WHERE is_recommended = 1 ORDER BY id DESC LIMIT 12")->fetchAll();
$active_ads = $pdo->query("SELECT * FROM ads WHERE position = 'shop' ORDER BY id DESC LIMIT 3")->fetchAll();

$pageTitle = "العروض الحصرية";
include 'includes/header.php';
?>

<div class="hero-section py-5 text-white mb-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3 h2">عروض Dentl Hub الحصرية</h1>
        <p class="lead opacity-75">اكتشف أفضل الخصومات على الأدوات والمستلزمات الطبية</p>
    </div>
</div>

<div class="container py-2 mb-5">
    <!-- Active Ads/Banners -->
    <?php if (!empty($active_ads)): ?>
        <div class="row g-4 mb-5">
            <?php foreach ($active_ads as $ad): ?>
                <div class="col-md-4">
                    <a href="<?= $ad['link_url'] ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 20px;">
                            <img src="uploads/ads/<?= $ad['image_url'] ?>" class="img-fluid" alt="<?= $ad['title'] ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body p-3 text-center">
                                <h6 class="fw-bold text-dark mb-0"><?= $ad['title'] ?></h6>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Offers Grid -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0"><i class="fas fa-percentage text-danger me-2"></i> منتجات عليها خصومات</h4>
        <span class="badge bg-light text-muted border-0 p-2 px-3"><?= count($offers) ?> عرض متاح</span>
    </div>

    <div class="row g-4">
        <?php foreach ($offers as $p): ?>
            <div class="col-lg-3 col-md-6">
                <div class="item-card h-100 position-relative">
                    <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill shadow-sm" style="z-index: 5;">خصم خاص</span>
                    <div class="img-container">
                        <img src="uploads/products/<?= $p['image'] ?: 'default.png' ?>" alt="<?= $p['name'] ?>">
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-1 text-truncate"><?= $p['name'] ?></h6>
                        <div class="small text-muted mb-2"><?= $p['is_original'] ? 'منتج أصلي' : 'منتج تجاري' ?></div>
                        <div class="item-price text-danger"><?= $p['price'] ?> $</div>
                        <div class="small text-muted mb-3"><?= number_format($p['price'] * EXCHANGE_RATE) ?> ريال</div>
                        <button onclick="addToCart(<?= $p['id'] ?>, 'product')" class="btn btn-primary w-100 item-btn">
                            <i class="fas fa-cart-plus me-2"></i> أضف للسلة
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($offers)): ?>
            <div class="col-12 text-center py-5">
                <div class="opacity-25 mb-3"><i class="fas fa-tags fa-5x"></i></div>
                <h5 class="text-muted fw-bold">لا توجد عروض حالياً، انتظرونا قريباً!</h5>
                <a href="shop.php" class="btn btn-primary rounded-pill px-4 mt-3">تصفح المتجر</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
