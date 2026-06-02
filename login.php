<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';
// تحديد عنوان الصفحة
$pageTitle = "تسجيل الدخول";

// متغير لتخزين رسائل الخطأ في حال فشل تسجيل الدخول
$error = '';

/**
 * معالجة محاولة تسجيل الدخول عند إرسال النموذج (POST)
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تنظيف البريد الإلكتروني المدخل
    $email = cleanInput($_POST['email']);
    // كلمة المرور لا يتم تنظيفها لأنها ستخضع للتحقق المشفر
    $password = $_POST['password'];

    // البحث عن المستخدم في قاعدة البيانات باستخدام البريد الإلكتروني
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // التحقق من وجود المستخدم ومطابقة كلمة المرور المشفرة
    if ($user && password_verify($password, $user['password'])) {
        // تخزين بيانات المستخدم في الجلسة (Session) لبقائه مسجلاً للدخول
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        // التوجيه للصفحة الرئيسية بعد النجاح
        redirect('index.php');
    } else {
        // عرض رسالة خطأ في حال عدم تطابق البيانات
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة!";
    }
}

// تضمين رأس الصفحة
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <!-- تحديد عرض بطاقة تسجيل الدخول -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 fw-bold">تسجيل الدخول</h2>
                    
                    <!-- عرض رسالة الخطأ إن وجدت -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-3 small"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <!-- نموذج تسجيل الدخول -->
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="example@mail.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">كلمة المرور</label>
                            <input type="password" name="password" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="••••••••" required>
                        </div>
                        <!-- خيار تذكرني (شكلي حالياً) -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">تذكرني على هذا الجهاز</label>
                        </div>
                        <!-- زر الإرسال -->
                        <button type="submit" class="btn btn-primary w-100 btn-lg py-3 fw-bold rounded-3 shadow-sm">دخول</button>
                    </form>
                    
                    <!-- رابط إنشاء حساب جديد -->
                    <div class="text-center mt-4 small text-muted">
                        ليس لديك حساب؟ <a href="register.php" class="text-primary fw-bold text-decoration-none">إنشاء حساب جديد</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين تذييل الصفحة
include 'includes/footer.php'; 
?>
