<?php
// ملف الإعدادات الرئيسي للمنصة - Dentl Hub Configuration File

// إعدادات الاتصال بقاعدة البيانات (Database Credentials)
define('DB_HOST', 'localhost');      // اسم المستضيف (غالباً يكون localhost)
define('DB_USER', 'root');           // اسم مستخدم قاعدة البيانات (الافتراضي في XAMPP هو root)
define('DB_PASS', '');               // كلمة مرور قاعدة البيانات (تكون فارغة افتراضياً في XAMPP)
define('DB_NAME', 'denthub_db');     // اسم قاعدة البيانات التي سيتم التعامل معها

// إعدادات الموقع العامة (Site Settings)
define('SITE_NAME', 'Dentl Hub');                               // اسم الموقع الذي سيظهر في العناوين
define('BASE_URL', 'http://localhost/DentHub/');              // الرابط الرئيسي للموقع (يستخدم في الروابط المطلقة)

// إعدادات العملة والشحن (Currency & Shipping Settings)
define('EXCHANGE_RATE', 550);        // سعر صرف الدولار مقابل الريال اليمني (1 دولار = 550 ريال)
define('SHIPPING_FEE_YER', 500);     // قيمة رسوم التوصيل الثابتة بالريال اليمني
define('CURRENCY_USD', '$');         // رمز عملة الدولار
define('CURRENCY_YER', 'ر.ي');       // رمز عملة الريال اليمني

// إنشاء الاتصال بقاعدة البيانات باستخدام تقنية PDO لضمان الأمان والكفاءة
try {
    // محاولة إنشاء كائن PDO للاتصال
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,               // تفعيل وضع إظهار الأخطاء كمستثنيات
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // جعل جلب البيانات الافتراضي على شكل مصفوفة ترابطية
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"        // التأكد من أن الاتصال يدعم اللغة العربية (utf8mb4)
    ]);
} catch (PDOException $e) {
    // في حال فشل الاتصال، يتم إيقاف الموقع وإظهار رسالة الخطأ
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// بدء الجلسة (Session) إذا لم تكن قد بدأت بالفعل لتخزين بيانات المستخدم والسلة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * وظيفة لتنظيف المدخلات (Clean Input)
 * تستخدم لحماية الموقع من هجمات XSS والرموز غير المرغوب فيها
 */
function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

/**
 * وظيفة للتحويل إلى رابط آخر (Redirect)
 * تسهل عملية الانتقال بين الصفحات برمجياً
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * وظيفة لتنسيق السعر (Format Price)
 * تقوم بتحويل السعر من دولار إلى ريال وإرجاع مصفوفة تحتوي على القيمتين منسقتين
 */
function formatPrice($price_usd) {
    $price_yer = $price_usd * EXCHANGE_RATE; // حساب القيمة بالريال اليمني
    return [
        'usd' => number_format($price_usd, 2) . ' ' . CURRENCY_USD, // تنسيق سعر الدولار (رقمين بعد الفاصلة)
        'yer' => number_format($price_yer, 0) . ' ' . CURRENCY_YER  // تنسيق سعر الريال (بدون فواصل)
    ];
}

/**
 * وظيفة لعرض السعر المزدوج (Display Dual Price)
 * تقوم بعرض السعر بالدولار وبجانبه السعر بالريال اليمني داخل وسوم HTML
 */
function displayPrice($price_usd) {
    $prices = formatPrice($price_usd);
    return '<span class="price-usd">' . $prices['usd'] . '</span> <small class="text-muted price-yer">(' . $prices['yer'] . ')</small>';
}
?>
