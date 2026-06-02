<?php
include 'includes/config.php';

if (!isset($_GET['id'])) {
    redirect('kits.php');
}

$kit_id = $_GET['id'];

// Fetch Kit Details
$stmt = $pdo->prepare("SELECT k.*, s.name as subject_name FROM kits k JOIN subjects s ON k.subject_id = s.id WHERE k.id = ?");
$stmt->execute([$kit_id]);
$kit = $stmt->fetch();

if (!$kit) {
    redirect('kits.php');
}

// Fetch Kit Items
$stmt = $pdo->prepare("
    SELECT ki.*, p.name as product_name, p.image, p.price as individual_price, p.is_original 
    FROM kit_items ki 
    JOIN products p ON ki.product_id = p.id 
    WHERE ki.kit_id = ?
");
$stmt->execute([$kit_id]);
$items = $stmt->fetchAll();

$pageTitle = $kit['name'];
include 'includes/header.php';
?>

<div class="container py-5 mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb bg-light p-3 rounded-pill shadow-sm px-4">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none"><i class="fas fa-home me-1"></i> الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="kits.php" class="text-decoration-none">الحقائب الجامعية</a></li>
            <li class="breadcrumb-item active fw-bold text-dark" aria-current="page"><?= $kit['name'] ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Kit Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-radius: 25px;">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                        <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                                <i class="fas fa-university me-1"></i> <?= $kit['subject_name'] ?>
                            </span>
                            <h1 class="fw-bold text-dark h2 mb-0"><?= $kit['name'] ?></h1>
                        </div>
                        <?php if ($kit['is_approved_by_students']): ?>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> معتمد من الطلاب
                            </span>
                        <?php endif; ?>
                    </div>

                    <p class="text-muted lead mb-5 lh-lg"><?= nl2br($kit['description']) ?></p>

                    <h4 class="fw-bold text-dark mb-4 h5"><i class="fas fa-list-check me-2 text-primary"></i>محتويات هذه الحقيبة:</h4>
                    
                    <div class="table-responsive rounded-4 border overflow-hidden">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th class="text-start ps-4 py-3">الأداة</th>
                                    <th>النوع</th>
                                    <th>السعر الفردي</th>
                                    <th>الكمية</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_individual = 0;
                                foreach ($items as $item): 
                                    $total_individual += ($item['individual_price'] * $item['quantity']);
                                ?>
                                    <tr class="text-center">
                                        <td class="text-start ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-3 overflow-hidden me-3 shadow-sm border" style="width: 45px; height: 45px;">
                                                    <img src="uploads/products/<?= $item['image'] ?: 'default.png' ?>" class="w-100 h-100 object-fit-cover">
                                                </div>
                                                <span class="fw-bold text-dark"><?= $item['product_name'] ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge <?= $item['is_original'] ? 'bg-info' : 'bg-secondary' ?> bg-opacity-10 <?= $item['is_original'] ? 'text-info' : 'text-secondary' ?> px-2 py-1 rounded-pill">
                                                <?= $item['is_original'] ? 'أصلي' : 'تجاري' ?>
                                            </span>
                                        </td>
                                        <td><span class="text-muted small fw-bold"><?= $item['individual_price'] ?> $</span></td>
                                        <td><span class="badge bg-light text-dark px-3 py-1 rounded-pill border fw-bold"><?= $item['quantity'] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="text-muted small fw-bold"><i class="fas fa-info-circle me-1"></i> مجموع سعر الأدوات الفردية:</span>
                        <span class="text-decoration-line-through text-muted fw-bold"><?= $total_individual ?> $</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="card border-0 shadow-lg overflow-hidden bg-primary text-white mb-4" style="border-radius: 25px;">
                    <div class="card-body p-4 p-md-5 text-center position-relative">
                        <i class="fas fa-gift position-absolute top-0 end-0 m-4 opacity-25 fa-4x" style="transform: rotate(-15deg);"></i>
                        
                        <h4 class="fw-bold mb-4 h5">سعر الباقة المتكاملة</h4>
                        
                        <div class="mb-4">
                            <h2 class="h1 fw-bold mb-1"><?= $kit['price_package'] ?> $</h2>
                            <div class="h5 fw-bold opacity-75 fw-bold">≈ <?= number_format($kit['price_package'] * EXCHANGE_RATE) ?> ريال يمني</div>
                        </div>

                        <div class="bg-white bg-opacity-25 rounded-4 p-3 mb-4">
                            <div class="small fw-bold mb-1"><i class="fas fa-tags me-1"></i> وفرت مع هذه الحقيبة:</div>
                            <div class="h5 fw-bold mb-0 text-warning fw-bold"><?= $total_individual - $kit['price_package'] ?> $</div>
                        </div>

                        <button onclick="addToCart(<?= $kit['id'] ?>, 'kit')" class="btn btn-light text-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm hover-up">
                            <i class="fas fa-cart-plus me-2"></i> إضافة الحقيبة للسلة
                        </button>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                    <h6 class="fw-bold text-dark mb-3">شارك هذه الحقيبة مع زملائك:</h6>
                    <div class="d-flex gap-2">
                        <a href="https://wa.me/?text=<?= urlencode("شاهد حقيبة " . $kit['name'] . " المتوفرة على Dentl Hub: " . BASE_URL . "kit_details.php?id=" . $kit['id']) ?>" target="_blank" class="btn btn-outline-success flex-grow-1 rounded-pill py-2">
                            <i class="fab fa-whatsapp me-1"></i> واتساب
                        </a>
                        <button class="btn btn-outline-primary rounded-pill px-4 py-2" onclick="copyLink()">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href);
    Swal.fire({
        title: 'تم النسخ!',
        text: 'تم نسخ رابط الحقيبة إلى الحافظة',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
}
</script>

<?php include 'includes/footer.php'; ?>
