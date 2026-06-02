<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف المساعدة
include 'includes/config.php';

// متغير للتحقق مما إذا تم إرسال الرسالة بنجاح
$message_sent = false;

// التحقق مما إذا كان المستخدم قد ضغط على زر الإرسال (POST)
if (isset($_POST['send_message'])) {
    // تنظيف وترتيب المدخلات القادمة من النموذج (Form)
    $name = cleanInput($_POST['name']);     // الاسم الكامل للمرسل
    $email = cleanInput($_POST['email']);   // البريد الإلكتروني
    $phone = cleanInput($_POST['phone']);   // رقم الهاتف
    $subject = cleanInput($_POST['subject']); // موضوع الرسالة
    $message = cleanInput($_POST['message']); // محتوى الرسالة

    try {
        // تجهيز استعلام SQL لإدراج الرسالة في جدول 'messages'
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        // تنفيذ الاستعلام مع تمرير القيم المنظفة
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        // تحديث الحالة لتبين نجاح الإرسال
        $message_sent = true;
    } catch (PDOException $e) {
        // في حال حدوث خطأ في قاعدة البيانات، يتم عرض رسالة خطأ للمستخدم
        $error = "عذراً، حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة لاحقاً.";
    }
}

// تحديد عنوان الصفحة
$pageTitle = "اتصل بنا";
// تضمين رأس الصفحة (الهيدر)
include 'includes/header.php';
?>

<!-- قسم العنوان الرئيسي (Hero Section) لصفحة اتصل بنا -->
<div class="hero-section py-5 text-white mb-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3 h2">اتصل بنا</h1>
        <p class="lead opacity-75">نحن هنا للإجابة على استفساراتكم ومساعدتكم في أي وقت</p>
    </div>
</div>

<div class="container py-2 mb-5">
    <div class="row g-5">
        <!-- عمود معلومات التواصل (Contact Information) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 25px;">
                <h4 class="fw-bold text-dark mb-4">معلومات التواصل</h4>
                
                <!-- عرض الموقع الجغرافي -->
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-map-marker-alt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">الموقع</h6>
                        <p class="text-muted small mb-0">اليمن، إب، شارع الجامعة</p>
                    </div>
                </div>

                <!-- عرض رقم الواتساب -->
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                        <i class="fab fa-whatsapp fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">واتساب</h6>
                        <p class="text-muted small mb-0">+967 770 000 000</p>
                    </div>
                </div>

                <!-- عرض البريد الإلكتروني -->
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 me-3">
                        <i class="fas fa-envelope fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">البريد الإلكتروني</h6>
                        <p class="text-muted small mb-0">support@denthub.com</p>
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <!-- روابط منصات التواصل الاجتماعي -->
                <h6 class="fw-bold text-dark mb-3">تابعنا على منصات التواصل:</h6>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-light rounded-circle shadow-sm text-primary" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-light rounded-circle shadow-sm text-danger" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-light rounded-circle shadow-sm text-info" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>

        <!-- عمود نموذج المراسلة (Contact Form) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 25px;">
                <?php if ($message_sent): ?>
                    <!-- عرض رسالة نجاح في حال تم الإرسال -->
                    <div class="alert alert-success border-0 rounded-4 p-4 mb-0 text-center">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <h4 class="fw-bold">تم إرسال رسالتك بنجاح!</h4>
                        <p class="mb-0">شكراً لتواصلك معنا، سيقوم فريقنا بالرد عليك في أقرب وقت ممكن.</p>
                        <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-3">العودة للرئيسية</a>
                    </div>
                <?php else: ?>
                    <!-- عرض رسالة خطأ إذا وجد -->
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger border-0 rounded-4 p-3 mb-4">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    <h4 class="fw-bold text-dark mb-4">أرسل لنا رسالة</h4>
                    <!-- نموذج المراسلة -->
                    <form method="POST" action="contact.php" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">الاسم الكامل</label>
                            <input type="text" name="name" class="form-control bg-light border-0 p-3 rounded-4 shadow-none" placeholder="أدخل اسمك" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control bg-light border-0 p-3 rounded-4 shadow-none" placeholder="example@mail.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control bg-light border-0 p-3 rounded-4 shadow-none" placeholder="77x xxx xxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">الموضوع</label>
                            <select name="subject" class="form-select bg-light border-0 p-3 rounded-4 shadow-none">
                                <!-- تحديد الموضوع تلقائياً إذا جاء عبر الرابط (GET) من صفحات العيادات -->
                                <option value="استفسار عام" <?= (isset($_GET['subject']) && $_GET['subject'] == 'استفسار عام') ? 'selected' : '' ?>>استفسار عام</option>
                                <option value="مشكلة في الطلب" <?= (isset($_GET['subject']) && $_GET['subject'] == 'مشكلة في الطلب') ? 'selected' : '' ?>>مشكلة في الطلب</option>
                                <option value="الاشتراك في الباقة الأساسية" <?= (isset($_GET['subject']) && $_GET['subject'] == 'الاشتراك في الباقة الأساسية') ? 'selected' : '' ?>>الاشتراك في الباقة الأساسية</option>
                                <option value="الاشتراك في الباقة الاحترافية" <?= (isset($_GET['subject']) && $_GET['subject'] == 'الاشتراك في الباقة الاحترافية') ? 'selected' : '' ?>>الاشتراك في الباقة الاحترافية</option>
                                <option value="طلب باقة مخصصة للعيادة" <?= (isset($_GET['subject']) && $_GET['subject'] == 'طلب باقة مخصصة للعيادة') ? 'selected' : '' ?>>طلب باقة مخصصة للعيادة</option>
                                <option value="تسجيل عيادة جديدة" <?= (isset($_GET['subject']) && $_GET['subject'] == 'تسجيل عيادة جديدة') ? 'selected' : '' ?>>تسجيل عيادة جديدة</option>
                                <option value="اقتراح" <?= (isset($_GET['subject']) && $_GET['subject'] == 'اقتراح') ? 'selected' : '' ?>>اقتراح</option>
                                <option value="أخرى" <?= (isset($_GET['subject']) && $_GET['subject'] == 'أخرى') ? 'selected' : '' ?>>أخرى</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">رسالتك</label>
                            <textarea name="message" rows="5" class="form-control bg-light border-0 p-3 rounded-4 shadow-none" placeholder="اكتب استفسارك هنا..." required></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" name="send_message" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                                إرسال الرسالة <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- قسم الخريطة (Map Placeholder) -->
    <div class="mt-5">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 25px;">
            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                <div class="text-center opacity-25">
                    <i class="fas fa-map-marked-alt fa-5x mb-3"></i>
                    <h4 class="fw-bold">خريطة الموقع (Google Maps)</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين الفوتر
include 'includes/footer.php'; 
?>
