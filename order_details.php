<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('orders.php');
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch Order Info (ensure it belongs to user or user is admin)
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND (user_id = ? OR ? = 'admin')");
$stmt->execute([$order_id, $user_id, $_SESSION['user_role']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

// Fetch Order Items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as p_name, p.image as p_image, k.name as k_name 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    LEFT JOIN kits k ON oi.kit_id = k.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$pageTitle = "تفاصيل الطلب #" . $order_id;
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>تفاصيل الطلب #<?= $order_id ?></h2>
        <a href="orders.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-right"></i> العودة لطلباتي</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">المنتجات المطلوبة</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr class="text-center">
                                        <td class="text-start ps-4">
                                            <div class="d-flex align-items-center">
                                                <?php if ($item['p_image']): ?>
                                                    <img src="uploads/products/<?= $item['p_image'] ?>" width="40" height="40" class="rounded me-2 object-fit-cover">
                                                <?php endif; ?>
                                                <span><?= $item['p_name'] ?: $item['k_name'] ?></span>
                                            </div>
                                        </td>
                                        <td><?= $item['price'] ?> $</td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td class="fw-bold"><?= $item['price'] * $item['quantity'] ?> $</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">ملخص الطلب</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">حالة الطلب:</label>
                        <div class="fw-bold text-primary"><?= $order['status'] ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">تاريخ الطلب:</label>
                        <div><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">طريقة الدفع:</label>
                        <div><?= $order['payment_method'] ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">عنوان التوصيل:</label>
                        <div><?= $order['shipping_address'] ?></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">الإجمالي الكلي:</span>
                        <span class="fw-bold text-success fs-4"><?= $order['total_amount'] ?> $</span>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info small">
                <i class="fas fa-info-circle me-1"></i> إذا كان لديك أي استفسار حول الطلب، يرجى التواصل معنا عبر الواتساب مع ذكر رقم الطلب.
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
