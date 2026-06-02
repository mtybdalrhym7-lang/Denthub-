<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';

// تحديد عنوان الصفحة
$pageTitle = "سلة التسوق";

// التحقق مما إذا كان المستخدم مسجلاً للدخول، وإلا يتم تحويله لصفحة الدخول
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// الحصول على معرف المستخدم من الجلسة (Session)
$user_id = $_SESSION['user_id'];

/**
 * جلب عناصر السلة الخاصة بالمستخدم الحالي
 * يتم الربط مع جداول المنتجات (products) والحقائب (kits) لجلب تفاصيل كل عنصر
 */
$stmt = $pdo->prepare("
    SELECT c.*, 
           p.name as p_name, p.price as p_price, p.image as p_image,
           k.name as k_name, k.price_package as k_price, k.image as k_image
    FROM cart c
    LEFT JOIN products p ON c.product_id = p.id
    LEFT JOIN kits k ON c.kit_id = k.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

// متغير لتخزين المجموع الكلي للمنتجات
$total_price = 0;

// تضمين رأس الصفحة (الهيدر)
include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">سلة التسوق</h2>

    <div class="row">
        <!-- عمود عرض عناصر السلة -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <?php if (empty($cart_items)): ?>
                        <!-- عرض رسالة في حال كانت السلة فارغة -->
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                            <p class="lead">السلة فارغة حالياً.</p>
                            <a href="shop.php" class="btn btn-primary">اذهب للمتجر</a>
                        </div>
                    <?php else: ?>
                        <!-- جدول عرض المنتجات المضافة للسلة -->
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>السعر</th>
                                        <th>الكمية</th>
                                        <th>الإجمالي</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <?php 
                                            // تحديد الاسم والسعر والصورة بناءً على ما إذا كان العنصر منتجاً أم حقيبة
                                            if ($item['product_id']) {
                                                $name = $item['p_name'];
                                                $price = $item['p_price'];
                                                $image_path = 'uploads/products/' . ($item['p_image'] ?: 'default.png');
                                            } else {
                                                $name = $item['k_name'];
                                                $price = $item['k_price'];
                                                $image_path = 'uploads/kits/' . ($item['k_image'] ?: 'default_kit.png');
                                            }
                                            
                                            $subtotal = $price * $item['quantity']; // حساب الإجمالي لهذا العنصر
                                            $total_price += $subtotal; // إضافة المجموع للإجمالي الكلي للسلة
                                        ?>
                                        <tr id="cart-row-<?= $item['id'] ?>">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- عرض صورة المنتج أو الحقيبة -->
                                                    <div class="rounded overflow-hidden me-3 border shadow-sm" style="width: 60px; height: 60px;">
                                                        <img src="<?= $image_path ?>" alt="<?= $name ?>" class="w-100 h-100 object-fit-cover">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark"><?= $name ?></div>
                                                        <div class="small text-muted"><?= $item['product_id'] ? 'منتج فردي' : 'حقيبة متكاملة' ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- عرض السعر الفردي -->
                                            <td>
                                                <div class="fw-bold text-primary"><?= number_format($price, 2) ?> $</div>
                                                <div class="small text-muted"><?= number_format($price * EXCHANGE_RATE) ?> ر.ي</div>
                                            </td>
                                            <!-- حقل لتعديل الكمية -->
                                            <td style="width: 140px;">
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-secondary px-2" type="button" onclick="updateQty(<?= $item['id'] ?>, -1)">-</button>
                                                    <input type="number" class="form-control text-center fw-bold qty-input" id="qty-<?= $item['id'] ?>" data-id="<?= $item['id'] ?>" value="<?= $item['quantity'] ?>" min="1" readonly>
                                                    <button class="btn btn-outline-secondary px-2" type="button" onclick="updateQty(<?= $item['id'] ?>, 1)">+</button>
                                                </div>
                                            </td>
                                            <!-- عرض إجمالي العنصر (السعر * الكمية) -->
                                            <td>
                                                <div class="fw-bold text-dark"><?= number_format($subtotal, 2) ?> $</div>
                                                <div class="small text-muted"><?= number_format($subtotal * EXCHANGE_RATE) ?> ر.ي</div>
                                            </td>
                                            <!-- زر حذف العنصر من السلة -->
                                            <td>
                                                <button class="btn btn-sm btn-outline-danger rounded-circle remove-btn" data-id="<?= $item['id'] ?>" style="width: 32px; height: 32px;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- عمود ملخص السلة وإتمام الطلب -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">ملخص السلة</h4>
                    <!-- عرض المجموع قبل إضافة الشحن -->
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">الإجمالي الفرعي:</span>
                        <span class="fw-bold" id="grand-total"><?= number_format($total_price, 2) ?> $</span>
                    </div>
                    <?php 
                        // حساب رسوم الشحن من الدولار (بناءً على القيمة الثابتة بالريال في config)
                        $shipping_fee_usd = SHIPPING_FEE_YER / EXCHANGE_RATE; 
                    ?>
                    <!-- عرض رسوم التوصيل -->
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">رسوم التوصيل:</span>
                        <span class="text-danger fw-bold">+ <?= number_format($shipping_fee_usd, 2) ?> $</span>
                    </div>
                    <hr class="my-4 opacity-50">
                    <!-- عرض الإجمالي الكلي (المنتجات + الشحن) -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold fs-5">الإجمالي الكلي:</span>
                            <span class="fw-bold text-primary fs-3" id="total-price-final"><?= number_format($total_price + $shipping_fee_usd, 2) ?> $</span>
                        </div>
                        <div class="text-muted text-end fw-bold">≈ <?= number_format(($total_price + $shipping_fee_usd) * EXCHANGE_RATE) ?> ر.ي</div>
                    </div>
                    <!-- زر الانتقال لصفحة الدفع -->
                    <a href="checkout.php" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm <?= empty($cart_items) ? 'disabled' : '' ?>">
                        <i class="fas fa-check-circle me-2"></i> إتمام الشراء
                    </a>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-light rounded-4 border">
                <div class="small text-muted mb-2"><i class="fas fa-shield-alt text-success me-1"></i> تسوق آمن 100%</div>
                <div class="small text-muted"><i class="fas fa-truck text-primary me-1"></i> توصيل سريع لجميع أحياء إب</div>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين الفوتر
include 'includes/footer.php'; 
?>

<script>
/**
 * وظيفة لتحديث الكمية مع تأثير بصري
 */
function updateQty(id, delta) {
    const input = $(`#qty-${id}`);
    let newVal = parseInt(input.val()) + delta;
    if (newVal < 1) newVal = 1;
    
    input.val(newVal);
    
    // إرسال طلب التحديث للخادم
    $.post('cart_handler.php', {action: 'update_qty', cart_id: id, quantity: newVal}, function(response) {
        if(response.status === 'success') {
            // تحديث الصفحة لضمان دقة الحسابات
            location.reload();
        }
    });
}

$(document).ready(function() {
    // عند الضغط على زر الحذف
    $('.remove-btn').on('click', function() {
        const cartId = $(this).data('id');
        
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "سيتم حذف هذا العنصر من سلتك!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، احذفه',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('cart_handler.php', {action: 'remove', cart_id: cartId}, function() {
                    location.reload();
                });
            }
        });
    });
});
</script>
