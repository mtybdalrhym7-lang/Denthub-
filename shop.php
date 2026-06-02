<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';

// تحديد عنوان الصفحة
$pageTitle = "المتجر";
// تضمين رأس الصفحة
include 'includes/header.php';

// جلب جميع التصنيفات من قاعدة البيانات لعرضها في قائمة التصفية الجانبية
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

/**
 * منطق الفلترة والبحث (Filtering & Search Logic)
 * استقبال المعايير من رابط الصفحة (GET)
 */
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null; // معرف التصنيف المختار
$search = isset($_GET['search']) ? cleanInput($_GET['search']) : '';    // نص البحث المكتوب
$type = isset($_GET['type']) ? $_GET['type'] : '';                      // نوع المنتج (أصلي/تجاري)
$recommended = isset($_GET['recommended']) ? 1 : 0;                     // هل المنتج موصى به؟
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';                // طريقة الترتيب (الأحدث/الأقل سعراً/الأعلى سعراً)

// بناء الاستعلام البرمجي لجلب المنتجات بناءً على الفلاتر المختارة
$query = "SELECT * FROM products WHERE 1=1"; // جملة البداية (1=1 لتسهيل إضافة الشروط)
$params = []; // مصفوفة لتخزين قيم المعايير بأمان (لحماية SQL Injection)

// إضافة شرط التصنيف إذا تم اختياره
if ($category_id) {
    $query .= " AND category_id = ?";
    $params[] = $category_id;
}

// إضافة شرط البحث بالاسم أو الوصف
if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// إضافة شرط النوع (أصلي أو تجاري)
if ($type == 'original') {
    $query .= " AND is_original = 1";
} elseif ($type == 'commercial') {
    $query .= " AND is_original = 0";
}

// إضافة شرط المنتجات الموصى بها فقط
if ($recommended) {
    $query .= " AND is_recommended = 1";
}

// تحديد طريقة ترتيب النتائج
if ($sort == 'price_low') {
    $query .= " ORDER BY price ASC"; // من الأقل سعراً
} elseif ($sort == 'price_high') {
    $query .= " ORDER BY price DESC"; // من الأعلى سعراً
} else {
    $query .= " ORDER BY created_at DESC"; // الأحدث أولاً (الافتراضي)
}

// تنفيذ الاستعلام وجلب النتائج
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="row">
        <!-- القائمة الجانبية للفلاتر (Sidebar Filters) -->
        <div class="col-lg-3">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <!-- صندوق البحث -->
                <div class="card border-0 shadow-sm mb-4 rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-search text-primary me-2"></i> بحث</h6>
                        <form action="shop.php" method="GET">
                            <?php if($category_id): ?><input type="hidden" name="category" value="<?= $category_id ?>"><?php endif; ?>
                            <div class="input-group search-group">
                                <input type="text" name="search" class="form-control bg-light border-0 py-2" placeholder="اسم المنتج..." value="<?= htmlspecialchars($search) ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- قائمة التصنيفات -->
                <div class="card border-0 shadow-sm mb-4 rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-th-large text-primary me-2"></i> التصنيفات</h6>
                        <div class="d-flex flex-column gap-2">
                            <!-- زر عرض كل المنتجات -->
                            <a href="shop.php?search=<?= urlencode($search) ?>&type=<?= $type ?>&recommended=<?= $recommended ?>&sort=<?= $sort ?>" 
                               class="btn btn-sm text-end <?= !$category_id ? 'btn-primary' : 'btn-light' ?> rounded-3 py-2 px-3">
                               الكل
                            </a>
                            <!-- حلقة تكرار لعرض التصنيفات المتاحة -->
                            <?php foreach ($categories as $cat): ?>
                                <a href="shop.php?category=<?= $cat['id'] ?>&search=<?= urlencode($search) ?>&type=<?= $type ?>&recommended=<?= $recommended ?>&sort=<?= $sort ?>" 
                                   class="btn btn-sm text-end <?= $category_id == $cat['id'] ? 'btn-primary' : 'btn-light' ?> rounded-3 py-2 px-3">
                                    <?= $cat['name'] ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- الفلاتر المتقدمة (نوع المنتج / الموصى به / الترتيب) -->
                <div class="card border-0 shadow-sm mb-4 rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-filter text-primary me-2"></i> تصفية متقدمة</h6>
                        <form action="shop.php" method="GET" id="filterForm">
                            <!-- الحفاظ على القيم الحالية عند تغيير الفلتر -->
                            <?php if($category_id): ?><input type="hidden" name="category" value="<?= $category_id ?>"><?php endif; ?>
                            <?php if($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"><?php endif; ?>
                            
                            <!-- فلتر النوع -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">النوع</label>
                                <select name="type" class="form-select bg-light border-0 rounded-3" onchange="this.form.submit()">
                                    <option value="">الكل</option>
                                    <option value="original" <?= $type == 'original' ? 'selected' : '' ?>>أصلي</option>
                                    <option value="commercial" <?= $type == 'commercial' ? 'selected' : '' ?>>تجاري</option>
                                </select>
                            </div>

                            <!-- فلتر الموصى به (سويتش) -->
                            <div class="mb-3">
                                <div class="form-check form-switch bg-light p-3 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label small fw-bold m-0" for="recSwitch">الموصى به فقط</label>
                                    <input class="form-check-input ms-0" type="checkbox" name="recommended" value="1" id="recSwitch" <?= $recommended ? 'checked' : '' ?> onchange="this.form.submit()">
                                </div>
                            </div>

                            <!-- خيارات الترتيب -->
                            <div class="mb-0">
                                <label class="form-label small fw-bold text-muted">ترتيب حسب</label>
                                <select name="sort" class="form-select bg-light border-0 rounded-3" onchange="this.form.submit()">
                                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>الأحدث</option>
                                    <option value="price_low" <?= $sort == 'price_low' ? 'selected' : '' ?>>الأقل سعراً</option>
                                    <option value="price_high" <?= $sort == 'price_high' ? 'selected' : '' ?>>الأعلى سعراً</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- عرض المنتجات (Products Grid) -->
        <div class="col-lg-9">
            <div class="row g-4">
                <?php if (empty($products)): ?>
                    <!-- رسالة في حال عدم وجود نتائج -->
                    <div class="col-12 text-center py-5">
                        <div class="bg-light rounded-5 p-5">
                            <i class="fas fa-search fa-4x text-muted mb-4 opacity-25"></i>
                            <h4 class="fw-bold">لم نجد أي منتجات!</h4>
                            <p class="text-muted">حاول تغيير معايير البحث أو الفلاتر.</p>
                            <a href="shop.php" class="btn btn-primary rounded-pill px-4">إعادة ضبط الكل</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- عرض كل منتج داخل بطاقة (Card) -->
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="item-card h-100">
                                <!-- شارة "موصى به" إذا كانت مفعلة -->
                                <?php if($product['is_recommended']): ?>
                                    <span class="badge bg-warning text-dark position-absolute m-3 shadow-sm" style="z-index: 1;">
                                        <i class="fas fa-star me-1"></i> موصى به
                                    </span>
                                <?php endif; ?>
                                <!-- صورة المنتج مع رابط للتفاصيل -->
                                <div class="img-container">
                                    <a href="product_details.php?id=<?= $product['id'] ?>">
                                        <img src="uploads/products/<?= $product['image'] ?: 'default.png' ?>" alt="<?= $product['name'] ?>">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <!-- نوع المنتج (أصلي أو تجاري) -->
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge <?= $product['is_original'] ? 'bg-info bg-opacity-10 text-info' : 'bg-secondary bg-opacity-10 text-secondary' ?> py-1 px-2 rounded-2" style="font-size: 0.7rem;">
                                            <?= $product['is_original'] ? 'أصلي' : 'تجاري' ?>
                                        </span>
                                    </div>
                                    <!-- اسم المنتج ورابط التفاصيل -->
                                    <h6 class="fw-bold mb-2">
                                        <a href="product_details.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark hover-primary"><?= $product['name'] ?></a>
                                    </h6>
                                    <!-- عرض السعر المزدوج (دولار/ريال) -->
                                    <div class="item-price mb-3"><?= displayPrice($product['price']) ?></div>
                                    <!-- زر الإضافة للسلة -->
                                    <button onclick="addToCart(<?= $product['id'] ?>, 'product')" class="btn btn-primary w-100 item-btn py-2">
                                        <i class="fas fa-cart-plus me-2"></i> أضف للسلة
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين الفوتر
include 'includes/footer.php'; 
?>
