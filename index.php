<?php
// تضمين ملف الإعدادات الرئيسي للاتصال بقاعدة البيانات والوظائف العامة
include 'includes/config.php';

// تحديد عنوان الصفحة الذي سيظهر في الهيدر
$pageTitle = "الرئيسية";

// تضمين ملف الهيدر (رأس الصفحة) الذي يحتوي على القائمة العلوية والتنسيقات
include 'includes/header.php';

/**
 * جلب الحقائب الجامعية المميزة (Featured Kits)
 * يتم ربط جدول الحقائب مع المواد والمستويات الدراسية لجلب البيانات كاملة
 */
$featured_kits = $pdo->query("
    SELECT k.*, s.name as subject_name, l.name as level_name 
    FROM kits k 
    JOIN subjects s ON k.subject_id = s.id 
    JOIN levels l ON s.level_id = l.id 
    LIMIT 5
")->fetchAll();

/**
 * جلب المنتجات المميزة (Featured Products)
 * يتم جلب المنتجات التي تم وضع علامة 'is_recommended' عليها من قبل الإدارة
 */
$featured_products = $pdo->query("SELECT * FROM products WHERE is_recommended = 1 LIMIT 4")->fetchAll();
?>

<!-- قسم الـ Hero (واجهة الصفحة الرئيسية) -->
<section class="hero-section mb-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- النص التعريفي والأزرار -->
            <div class="col-lg-6 text-center text-lg-end mb-5 mb-lg-0">
                <div class="mb-4">
                    <!-- عرض شعار الموقع مع تأثيرات بصرية -->
                    <img src="assets/img/logo.png" alt="<?= SITE_NAME ?>" height="80" class="mb-3" style="filter: brightness(0) invert(1);">
                    <h1 class="display-4 fw-bold mb-3">متجر <span class="text-warning">Dentl Hub</span></h1>
                    <p class="lead mb-4 opacity-75">أدوات أصلية - KITS جاهزة - توصيل سريع لمستلزماتك الطبية في مكان واحد.</p>
                </div>
                <!-- أزرار الانتقال السريع للمتجر والحقائب -->
                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                    <a href="shop.php" class="hero-btn hero-btn-white shadow">
                        <i class="fas fa-shopping-bag ms-2"></i> تسوق الآن
                    </a>
                    <a href="kits.php" class="hero-btn hero-btn-outline">
                        <i class="fas fa-graduation-cap ms-2"></i> عرض KITS الجامعية
                    </a>
                </div>
            </div>
            <!-- صورة توضيحية بجانب النص (تظهر في الشاشات الكبيرة) -->
            <div class="col-lg-6 text-center">
                <?php if(file_exists('assets/img/hero-img.png')): ?>
                    <!-- عرض الصورة الحقيقية إذا كانت موجودة -->
                    <img src="assets/img/hero-img.png" alt="Dental Kit" class="img-fluid" style="max-height: 450px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
                <?php else: ?>
                    <!-- عرض أيقونات بديلة في حال عدم وجود الصورة -->
                    <div class="hero-icon-placeholder">
                        <i class="fas fa-tooth fa-10x text-white opacity-25"></i>
                        <div class="mt-4">
                            <i class="fas fa-kit-medical fa-5x text-warning mx-2"></i>
                            <i class="fas fa-stethoscope fa-5x text-white mx-2"></i>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- قسم مميزات المنصة (Features Row) -->
    <div class="row g-4 mb-5 pb-5 border-bottom">
        <!-- ميزة الدعم الفني -->
        <div class="col-md-2 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h6 class="fw-bold mb-0">دعم فني</h6>
                <small class="text-muted">خدمة عملاء متميزة</small>
            </div>
        </div>
        <!-- ميزة إعادة الشراء -->
        <div class="col-md-2 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-sync"></i></div>
                <h6 class="fw-bold mb-0">إعادة شراء سهلة</h6>
                <small class="text-muted">للمواد المستهلكة</small>
            </div>
        </div>
        <!-- ميزة جودة المنتجات -->
        <div class="col-md-3 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h6 class="fw-bold mb-0">منتجات أصلية</h6>
                <small class="text-muted">جودة مضمونة 100%</small>
            </div>
        </div>
        <!-- ميزة التوصيل السريع -->
        <div class="col-md-2 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-truck"></i></div>
                <h6 class="fw-bold mb-0">توصيل سريع</h6>
                <small class="text-muted">داخل مدينة إب</small>
            </div>
        </div>
        <!-- ميزة الطلب الجماعي -->
        <div class="col-md-3 col-12">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h6 class="fw-bold mb-0">طلب جماعي</h6>
                <small class="text-muted">خصومات تصل إلى 15%</small>
            </div>
        </div>
    </div>

    <!-- قسم الحقائب الجامعية الجاهزة (Ready University KITS) -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0"><i class="fas fa-graduation-cap text-primary me-2"></i> KITS الجامعية الجاهزة</h3>
            <a href="kits.php" class="btn btn-link text-decoration-none fw-bold">عرض الكل</a>
        </div>
        
        <div class="row g-4">
            <!-- حلقة تكرار لعرض الحقائب المجلوبة من قاعدة البيانات -->
            <?php foreach ($featured_kits as $kit): ?>
                <div class="col-lg-2 col-md-4 col-6" style="flex: 0 0 20%; max-width: 20%;">
                    <div class="item-card h-100">
                        <div class="img-container">
                            <!-- عرض صورة الحقيبة أو صورة افتراضية -->
                            <img src="uploads/kits/<?= $kit['image'] ?: 'default_kit.png' ?>" alt="<?= $kit['name'] ?>">
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1 text-truncate" title="<?= $kit['name'] ?>"><?= $kit['name'] ?></h6>
                            <div class="small text-muted mb-2"><?= $kit['level_name'] ?></div>
                            <!-- عرض السعر بالريال اليمني -->
                            <div class="item-price"><?= number_format($kit['price_package'] * EXCHANGE_RATE) ?> <small>ريال</small></div>
                            <div class="d-flex flex-column gap-2 mt-3">
                                <a href="kit_details.php?id=<?= $kit['id'] ?>" class="btn btn-outline-primary btn-sm item-btn">عرض التفاصيل</a>
                                <!-- زر الإضافة للسلة عبر JavaScript -->
                                <button onclick="addToCart(<?= $kit['id'] ?>, 'kit')" class="btn btn-light btn-sm rounded-circle shadow-sm" style="width: 35px; height: 35px; margin: 0 auto;">
                                    <i class="fas fa-cart-plus text-primary"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- قسم المنتجات المختارة (Featured Products) -->
    <section class="mb-5 py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0"><i class="fas fa-star text-warning me-2"></i> منتجات مختارة</h3>
            <a href="shop.php" class="btn btn-link text-decoration-none fw-bold">عرض المتجر</a>
        </div>
        <div class="row g-4">
            <!-- حلقة تكرار لعرض المنتجات المميزة -->
            <?php foreach ($featured_products as $p): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="item-card h-100">
                        <div class="img-container">
                            <img src="uploads/products/<?= $p['image'] ?: 'default.png' ?>" alt="<?= $p['name'] ?>">
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1 text-truncate"><?= $p['name'] ?></h6>
                            <div class="small text-muted mb-2"><?= $p['is_original'] ? 'منتج أصلي' : 'منتج تجاري' ?></div>
                            <!-- عرض السعر بالدولار والريال -->
                            <div class="item-price"><?= $p['price'] ?> $</div>
                            <div class="small text-muted mb-3"><?= number_format($p['price'] * EXCHANGE_RATE) ?> ريال</div>
                            <button onclick="addToCart(<?= $p['id'] ?>, 'product')" class="btn btn-primary w-100 item-btn">
                                <i class="fas fa-cart-plus me-2"></i> أضف للسلة
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- بانر الخدمات (Services Banner) للطلاب والعيادات -->
    <section class="mb-5">
        <div class="card bg-light border-0 rounded-5 p-4 p-md-5 overflow-hidden position-relative">
            <div class="row align-items-center position-relative z-index-2">
                <div class="col-md-8 text-center text-md-end">
                    <h2 class="fw-bold mb-3">هل أنت طالب جامعي أو صاحب عيادة؟</h2>
                    <p class="lead text-muted mb-4">اكتشف حلولنا المتكاملة من الطلبات الجماعية للطلاب واشتراكات التزويد الدوري للعيادات.</p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3">
                        <a href="group_orders.php" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">ابدأ طلب جماعي</a>
                        <a href="clinics.php" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">خدمات العيادات</a>
                    </div>
                </div>
                <!-- أيقونة خلفية كبيرة تعطي لمسة جمالية -->
                <div class="col-md-4 d-none d-md-block text-center">
                    <i class="fas fa-hospital-user fa-10x opacity-10 text-primary"></i>
                </div>
            </div>
        </div>
    </section>
</div>

<?php 
// تضمين ملف الفوتر (تذييل الصفحة) الذي يحتوي على روابط التواصل وحقوق النشر
include 'includes/footer.php'; 
?>
