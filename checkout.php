<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';
// تحديد عنوان الصفحة
$pageTitle = "إتمام الشراء";

// التحقق من تسجيل دخول المستخدم قبل السماح له بالوصول لصفحة الدفع
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// جلب معرف المستخدم الحالي من الجلسة
$user_id = $_SESSION['user_id'];

/**
 * جلب مجموع أسعار المنتجات الموجودة في السلة حالياً
 * يتم حساب (الكمية * السعر) لكل عنصر (منتج أو حقيبة) ثم جمعهم
 */
$stmt = $pdo->prepare("
    SELECT SUM(qty_price) as total FROM (
        SELECT c.quantity * COALESCE(p.price, k.price_package) as qty_price
        FROM cart c
        LEFT JOIN products p ON c.product_id = p.id
        LEFT JOIN kits k ON c.kit_id = k.id
        WHERE c.user_id = ?
    ) as subquery
");
$stmt->execute([$user_id]);
$total_amount = $stmt->fetchColumn();

// إذا كانت السلة فارغة، يتم إعادة توجيه المستخدم لصفحة السلة
if (!$total_amount) {
    redirect('cart.php');
}

// حساب رسوم الشحن الثابتة بالدولار (بناءً على القيمة بالريال في config)
$shipping_fee_usd = SHIPPING_FEE_YER / EXCHANGE_RATE;
// حساب الإجمالي الكلي (المنتجات + الشحن)
$grand_total = $total_amount + $shipping_fee_usd;

/**
 * معالجة طلب الشراء عند إرسال النموذج (POST)
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تنظيف المدخلات
    $shipping_address = cleanInput($_POST['address']);
    $payment_method = cleanInput($_POST['payment_method']);
    
    // التعامل مع صورة السند في حال كان الدفع تحويل بنكي أو عبر الكريمي
    $receipt_image = '';
    if (($payment_method == 'تحويل بنكي' || $payment_method == 'كريمي') && isset($_FILES['receipt']) && $_FILES['receipt']['error'] == 0) {
        $upload_dir = 'uploads/receipts/';
        // إنشاء المجلد إذا لم يكن موجوداً
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
        $receipt_image = 'receipt_' . time() . '.' . $ext; // تسمية الصورة باسم فريد باستخدام الوقت
        move_uploaded_file($_FILES['receipt']['tmp_name'], $upload_dir . $receipt_image);
    }

    try {
        // بدء عملية Transaction لضمان تنفيذ جميع الخطوات معاً أو إلغائها جميعاً في حال الخطأ
        $pdo->beginTransaction();

        // 1. إنشاء سجل جديد للطلب في جدول 'orders'
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_fee, payment_method, payment_receipt, shipping_address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $grand_total, $shipping_fee_usd, $payment_method, $receipt_image, $shipping_address]);
        $order_id = $pdo->lastInsertId(); // الحصول على رقم الطلب الذي تم إنشاؤه

        // 2. جلب عناصر السلة لنقلها إلى تفاصيل الطلب (order_items)
        $stmt = $pdo->prepare("
            SELECT c.*, COALESCE(p.price, k.price_package) as price
            FROM cart c
            LEFT JOIN products p ON c.product_id = p.id
            LEFT JOIN kits k ON c.kit_id = k.id
            WHERE c.user_id = ?
        ");
        $stmt->execute([$user_id]);
        $cart_items = $stmt->fetchAll();

        // إدراج كل عنصر من السلة في جدول 'order_items' المرتبط بالطلب
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, kit_id, quantity, price) VALUES (?, ?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $stmt_item->execute([$order_id, $item['product_id'], $item['kit_id'], $item['quantity'], $item['price']]);
        }

        // 3. مسح سلة التسوق للمستخدم بعد إتمام الطلب بنجاح
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        // تنفيذ كافة العمليات في قاعدة البيانات
        $pdo->commit();
        
        // تخزين رسالة نجاح في الجلسة وتحويل المستخدم لصفحة النجاح
        $_SESSION['order_success'] = "تم إرسال طلبك بنجاح! رقم الطلب: #" . $order_id;
        redirect('order_success.php');

    } catch (Exception $e) {
        // في حال حدوث أي خطأ، يتم التراجع عن كافة العمليات السابقة لضمان سلامة البيانات
        $pdo->rollBack();
        $error = "حدث خطأ أثناء معالجة الطلب: " . $e->getMessage();
    }
}

// تضمين الهيدر
include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">إتمام الشراء</h2>

    <div class="row">
        <!-- عمود نموذج البيانات -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="mb-4">بيانات التوصيل والدفع</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <!-- حقل العنوان -->
                        <div class="mb-3">
                            <label class="form-label">عنوان التوصيل (المدينة - الحي - الشارع)</label>
                            <textarea name="address" class="form-control" rows="3" required placeholder="مثال: إب - شارع الجامعة - عمارة الأمل"></textarea>
                        </div>
                        
                        <!-- خيارات طريقة الدفع -->
                        <div class="mb-4">
                            <label class="form-label">طريقة الدفع</label>
                            <div class="form-check border p-3 rounded mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="الدفع عند الاستلام" checked onchange="toggleReceiptUpload()">
                                <label class="form-check-label ms-2" for="cod">
                                    <i class="fas fa-money-bill-wave text-success me-2"></i> الدفع عند الاستلام
                                </label>
                            </div>
                            <div class="form-check border p-3 rounded mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="bank" value="تحويل بنكي" onchange="toggleReceiptUpload()">
                                <label class="form-check-label ms-2" for="bank">
                                    <i class="fas fa-university text-primary me-2"></i> تحويل بنكي
                                </label>
                            </div>
                            <div class="form-check border p-3 rounded mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="kuraimi" value="كريمي" onchange="toggleReceiptUpload()">
                                <label class="form-check-label ms-2" for="kuraimi">
                                    <i class="fas fa-university text-primary me-2"></i> حوالة عبر الكريمي
                                </label>
                            </div>
                        </div>

                        <!-- قسم رفع السند (يظهر فقط عند اختيار الدفع البنكي/كريمي) -->
                        <div id="receipt-upload-section" class="mb-4 d-none">
                            <label class="form-label fw-bold">إرفاق صورة السند/التحويل</label>
                            <input type="file" name="receipt" class="form-control" accept="image/*" id="receipt-input">
                            <div class="form-text">يرجى رفع صورة واضحة لسند التحويل لتسريع عملية التأكيد.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1 rounded-pill fw-bold shadow">تأكيد الطلب</button>
                            <a href="cart.php" class="btn btn-light btn-lg border rounded-pill px-4">إلغاء</a>
                        </div>
                    </form>

<script>
/**
 * وظيفة لإظهار أو إخفاء حقل رفع السند بناءً على طريقة الدفع المختارة
 */
function toggleReceiptUpload() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const receiptSection = document.getElementById('receipt-upload-section');
    const receiptInput = document.getElementById('receipt-input');
    
    if (paymentMethod === 'تحويل بنكي' || paymentMethod === 'كريمي') {
        receiptSection.classList.remove('d-none');
        receiptInput.setAttribute('required', 'required'); // جعل الحقل مطلوباً
    } else {
        receiptSection.classList.add('d-none');
        receiptInput.removeAttribute('required'); // إزالة شرط المطلوبية
    }
}
</script>
                </div>
            </div>
        </div>

        <!-- عمود ملخص الطلب -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-4">ملخص الطلب</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>إجمالي المنتجات:</span>
                        <span class="fw-bold"><?= displayPrice($total_amount) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>رسوم التوصيل:</span>
                        <span class="text-danger fw-bold">+ <?= displayPrice($shipping_fee_usd) ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fs-5">الإجمالي الكلي:</span>
                        <span class="fs-5 fw-bold text-primary"><?= displayPrice($grand_total) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين الفوتر
include 'includes/footer.php'; 
?>
