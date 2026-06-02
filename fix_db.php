<?php
include 'includes/config.php';

echo "<h3>بدء تحديث قاعدة البيانات...</h3>";

try {
    // 1. إضافة عمود is_recommended لجدول products إذا لم يكن موجوداً
    $checkProduct = $pdo->query("SHOW COLUMNS FROM products LIKE 'is_recommended'");
    if ($checkProduct->rowCount() == 0) {
        $pdo->exec("ALTER TABLE products ADD COLUMN is_recommended BOOLEAN DEFAULT FALSE AFTER is_original");
        echo "✅ تم إضافة عمود is_recommended لجدول products<br>";
    } else {
        echo "ℹ️ عمود is_recommended موجود مسبقاً<br>";
    }

    // 2. إضافة عمود image لجدول kits إذا لم يكن موجوداً
    $checkKit = $pdo->query("SHOW COLUMNS FROM kits LIKE 'image'");
    if ($checkKit->rowCount() == 0) {
        $pdo->exec("ALTER TABLE kits ADD COLUMN image VARCHAR(255) AFTER description");
        echo "✅ تم إضافة عمود image لجدول kits<br>";
    } else {
        echo "ℹ️ عمود image موجود مسبقاً<br>";
    }

    // 3. إنشاء جدول messages إذا لم يكن موجوداً
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255),
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✅ تم إنشاء/تحديث جدول messages بنجاح<br>";

    // 4. تحديث عمود type في جدول accounting ليشمل المصروفات (expense)
    $pdo->exec("ALTER TABLE accounting MODIFY COLUMN type ENUM('payment', 'penalty', 'refund', 'expense') NOT NULL");
    echo "✅ تم تحديث أنواع العمليات المحاسبية لتشمل (المصروفات)<br>";

    // 5. إضافة عمود shipping_fee لجدول orders إذا لم يكن موجوداً
    $checkOrder = $pdo->query("SHOW COLUMNS FROM orders LIKE 'shipping_fee'");
    if ($checkOrder->rowCount() == 0) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_fee DECIMAL(10, 2) DEFAULT 0 AFTER total_amount");
        echo "✅ تم إضافة عمود shipping_fee لجدول orders<br>";
    } else {
        echo "ℹ️ عمود shipping_fee موجود مسبقاً<br>";
    }

    echo "<h4 style='color: green;'>تم تحديث قاعدة البيانات بنجاح! يمكنك الآن العودة للمنصة.</h4>";
    
    // حذف الملف بعد التنفيذ للامان
    // unlink(__FILE__); 

} catch (PDOException $e) {
    echo "<h4 style='color: red;'>حدث خطأ أثناء التحديث: " . $e->getMessage() . "</h4>";
}
?>
