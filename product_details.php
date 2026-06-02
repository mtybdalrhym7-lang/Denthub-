<?php
include 'includes/config.php';

if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$product_id = $_GET['id'];

// Fetch Product Details
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}

// Fetch Related Products
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category_id'], $product_id]);
$related_products = $stmt->fetchAll();

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<div class="container py-5 mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb bg-light p-3 rounded-pill shadow-sm px-4">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none"><i class="fas fa-home me-1"></i> الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="shop.php" class="text-decoration-none">المتجر</a></li>
            <li class="breadcrumb-item active fw-bold text-dark" aria-current="page"><?= $product['name'] ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 30px;">
                <div class="position-relative">
                    <img src="uploads/products/<?= $product['image'] ?: 'default.png' ?>" class="img-fluid w-100" alt="<?= $product['name'] ?>" style="min-height: 400px; object-fit: contain; background: #fdfdfd;">
                    <?php if ($product['is_recommended']): ?>
                        <span class="position-absolute top-0 start-0 m-4 badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas fa-star me-1"></i> موصى به
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <div class="d-flex align-items-center mb-3 flex-wrap gap-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                        <i class="fas fa-tag me-1"></i> <?= $product['category_name'] ?>
                    </span>
                    <span class="badge <?= $product['is_original'] ? 'bg-info' : 'bg-secondary' ?> bg-opacity-10 <?= $product['is_original'] ? 'text-info' : 'text-secondary' ?> px-3 py-2 rounded-pill fw-bold">
                        <?= $product['is_original'] ? 'منتج أصلي' : 'منتج تجاري' ?>
                    </span>
                </div>
                
                <h1 class="fw-bold text-dark mb-4 h2"><?= $product['name'] ?></h1>
                
                <div class="bg-light p-4 rounded-4 mb-4 shadow-sm border-start border-primary border-4">
                    <div class="d-flex align-items-baseline flex-wrap">
                        <h2 class="text-primary fw-bold mb-0 me-3 h1"><?= $product['price'] ?> <small class="fs-4">$</small></h2>
                        <span class="text-muted fs-5 fw-bold">≈ <?= number_format($product['price'] * EXCHANGE_RATE) ?> ريال يمني</span>
                    </div>
                </div>

                <div class="mb-5">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-align-right me-2 text-primary"></i>وصف المنتج:</h6>
                    <p class="text-muted lh-lg"><?= nl2br($product['description']) ?></p>
                </div>

                <!-- Action Section -->
                <div class="card border-0 bg-white shadow-sm p-4 mb-5" style="border-radius: 20px;">
                    <div class="row align-items-center g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted mb-2 d-block text-center">الكمية المطلوبة:</label>
                            <div class="input-group input-group-lg bg-light rounded-pill overflow-hidden border-0">
                                <button class="btn btn-light border-0 px-3" type="button" onclick="changeQty(-1)"><i class="fas fa-minus small"></i></button>
                                <input type="number" id="product-qty" class="form-control bg-light border-0 text-center fw-bold fs-5" value="1" min="1">
                                <button class="btn btn-light border-0 px-3" type="button" onclick="changeQty(1)"><i class="fas fa-plus small"></i></button>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label d-none d-md-block opacity-0">Action</label>
                            <button onclick="addToCart(<?= $product['id'] ?>, 'product', $('#product-qty').val())" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow">
                                <i class="fas fa-cart-plus me-2"></i> إضافة إلى السلة
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                                <i class="fas fa-truck-fast fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">توصيل سريع</h6>
                                <small class="text-muted">لباب منزلك أو عيادتك</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-3">
                                <i class="fas fa-shield-heart fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">ضمان حقيقي</h6>
                                <small class="text-muted">منتجات مختارة بعناية</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
        <div class="mt-5 pt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0 text-dark">منتجات مشابهة قد تعجبك</h3>
                <a href="shop.php?category=<?= $product['category_id'] ?>" class="btn btn-link text-decoration-none fw-bold">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
            </div>
            <div class="row g-4">
                <?php foreach ($related_products as $rp): ?>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                            <a href="product_details.php?id=<?= $rp['id'] ?>" class="text-decoration-none">
                                <img src="uploads/products/<?= $rp['image'] ?: 'default.png' ?>" class="card-img-top" alt="<?= $rp['name'] ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body p-3">
                                    <h6 class="card-title text-dark fw-bold text-truncate mb-2"><?= $rp['name'] ?></h6>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                        <span class="text-primary fw-bold"><?= $rp['price'] ?> $</span>
                                        <span class="small text-muted fw-bold"><?= number_format($rp['price'] * EXCHANGE_RATE) ?> ريال</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('product-qty');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    input.value = val;
}
</script>

<?php include 'includes/footer.php'; ?>
