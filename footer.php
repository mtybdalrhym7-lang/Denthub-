<!-- تذييل الصفحة الرئيسي - Main Footer -->
<footer class="footer mt-5">
    <div class="container">
        <div class="row">
            <!-- عمود معلومات عن المنصة -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3 text-white"><?= SITE_NAME ?></h5>
                <p class="opacity-75">المنصة المتكاملة لطلاب طب الأسنان والعيادات في اليمن. نسعى لتوفير أفضل الأدوات والمستلزمات بأفضل الأسعار وبأعلى معايير الجودة العالمية.</p>
                <!-- روابط التواصل الاجتماعي -->
                <div class="social-links mt-4">
                    <a href="#" class="btn btn-outline-light rounded-circle me-2" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle me-2" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle me-2" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <!-- عمود الروابط السريعة -->
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold mb-3">روابط سريعة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="footer-link">الرئيسية</a></li>
                    <li class="mb-2"><a href="kits.php" class="footer-link">حقائب الجامعات</a></li>
                    <li class="mb-2"><a href="shop.php" class="footer-link">المتجر الإلكتروني</a></li>
                    <li class="mb-2"><a href="group_orders.php" class="footer-link">الطلب الجماعي</a></li>
                </ul>
            </div>
            <!-- عمود الدعم والمساعدة -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-3">الدعم والمساعدة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="contact.php?subject=الأسئلة الشائعة" class="footer-link">الأسئلة الشائعة</a></li>
                    <li class="mb-2"><a href="contact.php?subject=سياسة التوصيل والشحن" class="footer-link">سياسة التوصيل والشحن</a></li>
                    <li class="mb-2"><a href="contact.php?subject=سياسة الاستبدال" class="footer-link">سياسة الاستبدال</a></li>
                    <li class="mb-2"><a href="contact.php" class="footer-link">اتصل بنا</a></li>
                </ul>
            </div>
            <!-- عمود النشرة البريدية -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-3">النشرة البريدية</h5>
                <p class="small opacity-75 mb-3">اشترك لتصلك أحدث العروض والمنتجات المضافة حديثاً.</p>
                <div class="input-group">
                    <input type="email" class="form-control rounded-start-pill border-0" placeholder="بريدك الإلكتروني">
                    <button class="btn btn-primary rounded-end-pill px-3" type="button">اشترك</button>
                </div>
            </div>
        </div>
        <hr class="my-4 opacity-25">
        <!-- حقوق النشر -->
        <div class="text-center">
            <p class="mb-0 small opacity-50">© 2026 <?= "abdurrahimmutie@gmail.com" ?> - جميع الحقوق محفوظة. صمم بكل ❤️ لخدمة مستقبل طب الأسنان في اليمن.</p>
        </div>
    </div>
</footer>

<!-- زر العودة للأعلى (Back to Top) -->
<button id="backToTop"><i class="fas fa-arrow-up"></i></button>

<!-- استيراد ملفات JavaScript الأساسية -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    /**
     * وظيفة لتحديث عدد المنتجات في شارة السلة
     */
    function updateCartBadge() {
        $.post('cart_handler.php', {action: 'get_count'}, function(data) {
            if (data.count !== undefined) {
                $('#cart-badge').text(data.count);
            }
        });
    }
    updateCartBadge(); // تشغيل الوظيفة عند تحميل الصفحة

    /**
     * منطق ظهور واختفاء زر العودة للأعلى عند التمرير
     */
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').fadeIn().css('display', 'flex');
        } else {
            $('#backToTop').fadeOut();
        }
    });

    /**
     * التمرير السلس للأعلى عند الضغط على الزر
     */
    $('#backToTop').click(function() {
        $('html, body').animate({scrollTop: 0}, 600);
        return false;
    });

    /**
     * إعدادات التنبيهات الاحترافية (Toast) باستخدام SweetAlert2
     */
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-start',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    /**
     * الوظيفة العالمية للإضافة إلى السلة (Add to Cart)
     * @param {number} id - معرف المنتج أو الحقيبة
     * @param {string} type - نوع العنصر (product أو kit)
     * @param {number} qty - الكمية المطلوبة
     */
    window.addToCart = function(id, type, qty = 1) {
        const data = { action: 'add', quantity: qty };
        if (type === 'product') data.product_id = id;
        else data.kit_id = id;

        // إرسال طلب الإضافة عبر AJAX
        $.post('cart_handler.php', data, function(response) {
            if (response.status === 'success') {
                // تحديث شارة السلة وعرض رسالة نجاح
                $('#cart-badge').text(response.total_items);
                Toast.fire({
                    icon: 'success',
                    title: response.message
                });
            } else {
                // في حال كان المستخدم غير مسجل، يتم عرض خيار تسجيل الدخول
                if (response.message.includes('تسجيل الدخول')) {
                    Swal.fire({
                        title: 'يرجى تسجيل الدخول',
                        text: 'يجب تسجيل الدخول لتتمكن من إضافة المنتجات للسلة',
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonText: 'تسجيل دخول',
                        cancelButtonText: 'إلغاء'
                    }).then((result) => {
                        if (result.isConfirmed) window.location.href = 'login.php';
                    });
                } else {
                    // عرض رسالة خطأ في حال فشل الإضافة
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            }
        });
    };
});
</script>
</body>
</html>
