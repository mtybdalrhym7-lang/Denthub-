<?php
include 'includes/config.php';

$pageTitle = 'اشتراكات العيادات';
include 'includes/header.php';
?>

<div class="hero-section py-5 text-white mb-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3 h2">اشتراكات العيادات (Clinic Subscriptions)</h1>
        <p class="lead opacity-75">وفر وقتك ومجهودك مع التزويد الدوري الموثوق لمستلزمات عيادتك</p>
    </div>
</div>

<div class="container py-2 mb-5">
    <div class="text-center mb-5">
        <h3 class="fw-bold text-dark">باقات التوريد المعتمدة</h3>
        <p class="text-muted">حلول ذكية لضمان استمرارية عمل عيادتك دون انقطاع</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Basic Plan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius: 25px;">
                <div class="card-body text-center p-4 p-md-5">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                        <i class="fas fa-leaf fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">الأساسية (Basic)</h3>
                    <p class="text-muted small mb-4">مثالية للعيادات الناشئة والناجحة</p>
                    <div class="mb-4">
                        <span class="display-5 fw-bold text-primary">50 $</span>
                        <span class="text-muted small">/ شهرياً</span>
                        <div class="text-muted small fw-bold mt-1">≈ <?= number_format(50 * EXCHANGE_RATE) ?> ريال يمني</div>
                    </div>
                    <ul class="list-unstyled text-start mb-5 border-top pt-4">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>قفازات (5 صناديق)</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>كمامات (2 صناديق)</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>مواد تعقيم أساسية</span></li>
                        <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>توصيل شهري منتظم</span></li>
                    </ul>
                    <button onclick="location.href='contact.php?subject=الاشتراك في الباقة الأساسية'" class="btn btn-outline-primary w-100 rounded-pill py-3 fw-bold">اشترك الآن</button>
                </div>
            </div>
        </div>

        <!-- Professional Plan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-lg border-primary border-2 overflow-hidden position-relative" style="border-radius: 25px; transform: scale(1.05); z-index: 1;">
                <div class="bg-primary text-white text-center py-2 fw-bold small">
                    <i class="fas fa-crown me-1"></i> الأكثر طلباً
                </div>
                <div class="card-body text-center p-4 p-md-5">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 70px; height: 70px;">
                        <i class="fas fa-user-md fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">الاحترافية (Pro)</h3>
                    <p class="text-muted small mb-4">للعيادات المتوسطة والكبيرة</p>
                    <div class="mb-4">
                        <span class="display-5 fw-bold text-primary">120 $</span>
                        <span class="text-muted small">/ شهرياً</span>
                        <div class="text-muted small fw-bold mt-1">≈ <?= number_format(120 * EXCHANGE_RATE) ?> ريال يمني</div>
                    </div>
                    <ul class="list-unstyled text-start mb-5 border-top pt-4">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>قفازات (15 صندوق)</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>كمامات (5 صناديق)</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>مواد تعقيم متكاملة</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>إبر تخدير وحقن</span></li>
                        <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>توصيل مرتين شهرياً</span></li>
                    </ul>
                    <button onclick="location.href='contact.php?subject=الاشتراك في الباقة الاحترافية'" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">اشترك الآن</button>
                </div>
            </div>
        </div>

        <!-- Custom Plan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius: 25px;">
                <div class="card-body text-center p-4 p-md-5">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                        <i class="fas fa-cog fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">المخصصة (Custom)</h3>
                    <p class="text-muted small mb-4">صمم باقتك حسب احتياجك الدقيق</p>
                    <div class="mb-4">
                        <span class="display-5 fw-bold text-secondary">-- $</span>
                        <span class="text-muted small">/ شهرياً</span>
                        <div class="text-muted small fw-bold mt-1">حسب المنتجات المختارة</div>
                    </div>
                    <ul class="list-unstyled text-start mb-5 border-top pt-4">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>اختر منتجاتك بنفسك</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>كميات غير محدودة</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>جدول توصيل مرن</span></li>
                        <li class="mb-0 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> <span>دعم فني وتوريدي مخصص</span></li>
                    </ul>
                    <button onclick="location.href='contact.php?subject=طلب باقة مخصصة للعيادة'" class="btn btn-outline-secondary w-100 rounded-pill py-3 fw-bold">تواصل معنا</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-light p-5 rounded-4 mt-5 shadow-sm border-0">
        <div class="row align-items-center g-4">
            <div class="col-md-8 text-center text-md-end">
                <h3 class="fw-bold text-dark mb-2">هل تمتلك عيادة وتريد استقراراً في التوريد؟</h3>
                <p class="mb-0 text-muted lead">انضم لأكثر من 50 عيادة في إب تعتمد على Dentl Hub كشريك توريد أساسي وموثوق.</p>
            </div>
            <div class="col-md-4 text-center text-md-start">
                <a href="contact.php?subject=تسجيل عيادة جديدة" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm">
                    سجل عيادتك الآن <i class="fas fa-hospital-user ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
