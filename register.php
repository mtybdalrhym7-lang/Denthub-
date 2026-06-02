<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';
// تحديد عنوان الصفحة
$pageTitle = "تسجيل حساب جديد";

// متغير لتخزين رسائل الخطأ في حال وجود مشاكل في التسجيل
$error = '';

/**
 * معالجة طلب تسجيل الحساب الجديد عند إرسال النموذج (POST)
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تنظيف وترتيب البيانات المدخلة من قبل المستخدم
    $full_name = cleanInput($_POST['full_name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = cleanInput($_POST['role']); // نوع الحساب (طالب أو عيادة)

    // التحقق من تطابق كلمة المرور مع تأكيدها
    if ($password !== $confirm_password) {
        $error = "كلمات المرور غير متطابقة!";
    } else {
        // التحقق مما إذا كان البريد الإلكتروني مستخدماً مسبقاً في النظام
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "البريد الإلكتروني مسجل مسبقاً!";
        } else {
            // تشفير كلمة المرور قبل حفظها في قاعدة البيانات لضمان الأمان القصوى
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // إدراج بيانات المستخدم الجديد في جدول 'users'
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$full_name, $email, $phone, $hashed_password, $role])) {
                // تسجيل دخول المستخدم تلقائياً بعد نجاح عملية التسجيل
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_role'] = $role;
                // التوجيه للصفحة الرئيسية
                redirect('index.php');
            } else {
                $error = "حدث خطأ أثناء التسجيل، حاول مرة أخرى.";
            }
        }
    }
}

// تضمين رأس الصفحة
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <!-- تحديد عرض بطاقة التسجيل -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 fw-bold">إنشاء حساب جديد</h2>
                    
                    <!-- عرض رسائل الخطأ إن وجدت -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-3 small"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <!-- نموذج التسجيل -->
                    <form method="POST">
                        <!-- حقل الاسم الكامل -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">الاسم الكامل</label>
                            <input type="text" name="full_name" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="مثال: محمد أحمد" required>
                        </div>
                        
                        <!-- حقل البريد الإلكتروني -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="example@mail.com" required>
                        </div>
                        
                        <!-- حقل رقم الهاتف -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="77x xxx xxx">
                        </div>
                        
                        <!-- حقل نوع الحساب -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">نوع الحساب</label>
                            <select name="role" class="form-select p-3 bg-light border-0 shadow-none rounded-3" required>
                                <option value="student">طالب طب أسنان</option>
                                <option value="clinic">عيادة</option>
                            </select>
                        </div>
                        
                        <!-- حقول كلمة المرور -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">كلمة المرور</label>
                                <input type="password" name="password" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="••••••••" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">تأكيد كلمة المرور</label>
                                <input type="password" name="confirm_password" class="form-control p-3 bg-light border-0 shadow-none rounded-3" placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <!-- زر إتمام التسجيل -->
                        <button type="submit" class="btn btn-primary w-100 btn-lg py-3 fw-bold rounded-3 shadow-sm">تسجيل الحساب</button>
                    </form>
                    
                    <!-- رابط تسجيل الدخول للمستخدمين المسجلين مسبقاً -->
                    <div class="text-center mt-4 small text-muted">
                        لديك حساب بالفعل؟ <a href="login.php" class="text-primary fw-bold text-decoration-none">تسجيل الدخول</a>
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
