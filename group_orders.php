<?php
include 'includes/config.php';

$pageTitle = "الطلب الجماعي";
include 'includes/header.php';

// Fetch Active Group Orders
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$stmt = $pdo->prepare("
    SELECT go.*, p.name as product_name, p.image, p.price as original_price,
    (SELECT COUNT(*) FROM group_order_participants WHERE group_order_id = go.id AND user_id = ?) as is_joined
    FROM group_orders go 
    JOIN products p ON go.product_id = p.id 
    WHERE go.status = 'active' AND go.end_date > NOW()
");
$stmt->execute([$user_id]);
$group_orders = $stmt->fetchAll();
?>

<div class="hero-section py-5 text-white mb-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3 h2">الطلب الجماعي (Group Orders)</h1>
        <p class="lead opacity-75">اجمع زملائك، وفروا معاً، واطلبوا الآن بخصومات حصرية للطلاب</p>
    </div>
</div>

<div class="container py-2 mb-5">
    <div class="row g-4">
        <?php foreach ($group_orders as $go): ?>
            <?php 
                $progress = ($go['current_count'] / $go['target_count']) * 100;
                $discounted_price = $go['original_price'] * (1 - ($go['discount_percentage'] / 100));
            ?>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">
                    <div class="row g-0 h-100">
                        <div class="col-md-4">
                            <div class="position-relative h-100">
                                <img src="uploads/products/<?= $go['image'] ?: 'default.png' ?>" class="img-fluid h-100" alt="<?= $go['product_name'] ?>" style="object-fit: cover; min-height: 200px;">
                                <div class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 m-2 rounded-pill small fw-bold">
                                    خصم <?= $go['discount_percentage'] ?>%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-dark mb-3"><?= $go['product_name'] ?></h5>
                                
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <div class="text-primary fs-3 fw-bold"><?= number_format($discounted_price, 2) ?> $</div>
                                    <div class="text-muted text-decoration-line-through small"><?= $go['original_price'] ?> $</div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between small mb-2 fw-bold">
                                        <span class="text-muted">اكتمال الطلب: <?= $go['current_count'] ?> / <?= $go['target_count'] ?></span>
                                        <span class="text-primary"><?= round($progress) ?>%</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 8px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $progress ?>%"></div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div class="small text-muted">
                                        <i class="fas fa-clock me-1"></i> ينتهي في: <span class="fw-bold"><?= date('Y-m-d', strtotime($go['end_date'])) ?></span>
                                    </div>
                                    <?php if ($go['is_joined']): ?>
                                        <button class="btn btn-success rounded-pill px-4 fw-bold disabled">
                                            <i class="fas fa-check-circle me-1"></i> تم الانضمام
                                        </button>
                                    <?php else: ?>
                                        <button onclick="joinGroupOrder(<?= $go['id'] ?>, this)" class="btn btn-primary rounded-pill px-4 fw-bold">انضم للطلب</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Create New Group Order CTA -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 bg-light border-dashed d-flex align-items-center justify-content-center p-5 text-center" style="border: 2px dashed #cbd5e0 !important;">
                <div class="py-3">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 80px; height: 80px;">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3">ابدأ طلب جماعي جديد</h4>
                    <p class="text-muted mb-4">هل تريد منتجاً غير موجود هنا؟ اختر أي منتج من المتجر وابدأ طلبه الجماعي الخاص بك وبزملائك.</p>
                    <a href="shop.php" class="btn btn-outline-primary rounded-pill px-5 py-2 fw-bold">تصفح المتجر</a>
                </div>
            </div>
        </div>
    </div>

    <!-- How it works -->
    <div class="mt-5 pt-5">
        <h3 class="fw-bold text-center mb-5">كيف يعمل الطلب الجماعي؟</h3>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div class="fs-1 text-primary mb-3">01</div>
                    <h5 class="fw-bold">اختر المنتج</h5>
                    <p class="text-muted small">تصفح المنتجات واختر ما تحتاجه أنت وزملائك.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="fs-1 text-primary mb-3">02</div>
                    <h5 class="fw-bold">شارك الرابط</h5>
                    <p class="text-muted small">شارك رابط الطلب مع زملائك للوصول للعدد المستهدف.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="fs-1 text-primary mb-3">03</div>
                    <h5 class="fw-bold">وفر المال</h5>
                    <p class="text-muted small">بمجرد اكتمال العدد، ستحصلون جميعاً على الخصم فوراً.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function joinGroupOrder(orderId, btn) {
    const $btn = $(btn);
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> جاري الانضمام...');

    $.ajax({
        url: 'group_order_handler.php',
        method: 'POST',
        data: {
            action: 'join',
            group_order_id: orderId
        },
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else if (response.status === 'info') {
                Swal.fire({
                    icon: 'info',
                    title: 'تنبيه',
                    text: response.message
                });
                $btn.prop('disabled', true).addClass('btn-success').removeClass('btn-primary').html('<i class="fas fa-check-circle me-1"></i> تم الانضمام');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: response.message
                });
                $btn.prop('disabled', false).text('انضم للطلب');
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'خطأ!',
                text: 'حدث خطأ في الاتصال بالخادم'
            });
            $btn.prop('disabled', false).text('انضم للطلب');
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
