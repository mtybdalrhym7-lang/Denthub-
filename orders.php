<?php
include 'includes/config.php';
$pageTitle = "طلباتي";

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">قائمة طلباتي</h2>

    <?php if (empty($orders)): ?>
        <div class="card shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <p class="lead">ليس لديك أي طلبات سابقة حالياً.</p>
                <a href="shop.php" class="btn btn-primary">ابدأ التسوق الآن</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($orders as $order): ?>
                <div class="col-12 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <div>
                                <span class="fw-bold">رقم الطلب: #<?= $order['id'] ?></span>
                                <span class="text-muted ms-3">التاريخ: <?= date('Y-m-d', strtotime($order['created_at'])) ?></span>
                            </div>
                            <span class="badge bg-<?= $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'cancelled' ? 'danger' : 'success') ?> p-2">
                                <?= $order['status'] ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i> العنوان: <?= $order['shipping_address'] ?></p>
                                    <p class="mb-0"><i class="fas fa-wallet me-2"></i> الدفع: <?= $order['payment_method'] ?></p>
                                </div>
                                <div class="col-md-3 text-center">
                                    <p class="mb-0 text-muted small">المبلغ الإجمالي</p>
                                    <h4 class="fw-bold text-primary mb-0"><?= $order['total_amount'] ?> $</h4>
                                </div>
                                <div class="col-md-3 text-end">
                                    <div class="d-flex flex-column gap-2">
                                        <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm rounded-pill">عرض التفاصيل</a>
                                        <?php if ($order['status'] == 'pending'): ?>
                                            <button onclick="cancelOrder(<?= $order['id'] ?>)" class="btn btn-outline-danger btn-sm rounded-pill">إلغاء الطلب</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function cancelOrder(orderId) {
    Swal.fire({
        title: 'إلغاء الطلب؟',
        text: "هل أنت متأكد من رغبتك في إلغاء هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، إلغاء الطلب',
        cancelButtonText: 'تراجع'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('order_handler.php', {action: 'cancel', order_id: orderId}, function(response) {
                if (response.status === 'success') {
                    Swal.fire('تم الإلغاء!', 'تم إلغاء طلبك بنجاح.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('خطأ!', response.message, 'error');
                }
            });
        }
    });
}
</script>
