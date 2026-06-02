<?php
// تضمين ملف الإعدادات للاتصال بقاعدة البيانات والوظائف العامة
include '../includes/config.php';

/**
 * التحقق من صلاحيات المسؤول (Auth check)
 * يتم التأكد من أن المستخدم مسجل للدخول وأن دوره هو 'admin' فقط
 */
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

// تحديد عنوان الصفحة لإدارة الرسائل
$page_title = 'إدارة الرسائل';

/**
 * منطق التحديد كمقروء (Mark as read logic)
 * عند الضغط على زر الصح، يتم تحديث حالة الرسالة في قاعدة البيانات
 */
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
    redirect('messages.php');
}

/**
 * منطق حذف الرسالة (Delete logic)
 * يتم حذف السجل نهائياً من قاعدة البيانات بعد تأكيد المستخدم
 */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    redirect('messages.php');
}

/**
 * جلب جميع الرسائل (Fetch Messages)
 * يتم ترتيب الرسائل من الأحدث إلى الأقدم
 */
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();

// تضمين الهيدر والسايد بار الخاص بلوحة التحكم
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <!-- شريط المهام العلوي -->
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">رسائل تواصل معنا</h4>
        </div>
    </div>

    <!-- بطاقة عرض الرسائل (Messages Card) -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">المرسل</th>
                            <th>الموضوع</th>
                            <th>الرسالة</th>
                            <th>التاريخ</th>
                            <th class="text-center">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- التحقق مما إذا كانت هناك رسائل لعرضها -->
                        <?php if (empty($messages)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">لا توجد رسائل حالياً</td>
                            </tr>
                        <?php else: ?>
                            <!-- حلقة تكرار لعرض كل رسالة في صف -->
                            <?php foreach ($messages as $m): ?>
                                <!-- تمييز الرسائل غير المقروءة بخط عريض وحد جانبي أزرق -->
                                <tr class="<?= $m['is_read'] ? 'opacity-75' : 'fw-bold border-start border-primary border-4' ?>">
                                    <td class="ps-4">
                                        <div><?= htmlspecialchars($m['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($m['email']) ?></small><br>
                                        <small class="text-muted"><?= htmlspecialchars($m['phone']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($m['subject']) ?></td>
                                    <td>
                                        <!-- عرض جزء من الرسالة مع خاصية التلميح عند الوقوف بالفأرة -->
                                        <div style="max-width: 300px;" class="text-truncate" title="<?= htmlspecialchars($m['message']) ?>">
                                            <?= htmlspecialchars($m['message']) ?>
                                        </div>
                                    </td>
                                    <td><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></td>
                                    <td class="text-center">
                                        <!-- مجموعة أزرار التحكم بالرسالة -->
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                            <?php if (!$m['is_read']): ?>
                                                <!-- زر التحديد كمقروء -->
                                                <a href="messages.php?mark_read=<?= $m['id'] ?>" class="btn btn-sm btn-light text-success" title="تحديد كمقروء">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <!-- زر عرض كامل التفاصيل في نافذة Modal -->
                                            <button type="button" class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#msgModal<?= $m['id'] ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <!-- زر الحذف النهائي -->
                                            <a href="messages.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>

                                        <!-- نافذة عرض تفاصيل الرسالة (Message Modal) -->
                                        <div class="modal fade" id="msgModal<?= $m['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4 border-0 shadow-lg">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-bold">تفاصيل الرسالة</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start" dir="rtl">
                                                        <!-- بيانات المرسل -->
                                                        <div class="mb-3">
                                                            <label class="small text-muted fw-bold d-block">المرسل:</label>
                                                            <div class="fw-bold text-dark"><?= htmlspecialchars($m['name']) ?></div>
                                                            <div class="small"><?= htmlspecialchars($m['email']) ?> | <?= htmlspecialchars($m['phone']) ?></div>
                                                        </div>
                                                        <!-- موضوع الرسالة -->
                                                        <div class="mb-3">
                                                            <label class="small text-muted fw-bold d-block">الموضوع:</label>
                                                            <div class="fw-bold text-dark"><?= htmlspecialchars($m['subject']) ?></div>
                                                        </div>
                                                        <hr>
                                                        <!-- محتوى الرسالة الكامل -->
                                                        <div>
                                                            <label class="small text-muted fw-bold d-block mb-2">الرسالة:</label>
                                                            <div class="p-3 bg-light rounded-3 lh-lg text-dark"><?= nl2br(htmlspecialchars($m['message'])) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                                                        <!-- زر للرد المباشر عبر البريد الإلكتروني -->
                                                        <a href="mailto:<?= $m['email'] ?>" class="btn btn-primary rounded-pill px-4">رد عبر البريد</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
// تضمين الفوتر
include 'includes/footer.php'; 
?>
