<?php
include '../includes/config.php';

// Auth check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'إدارة الاشتراكات';

// Handle Add/Edit Subscription
if (isset($_POST['save_subscription'])) {
    $clinic_id = $_POST['clinic_id'];
    $plan_type = $_POST['plan_type'];
    $monthly_price = $_POST['monthly_price'];
    $monthly_price_yer = $_POST['monthly_price_yer'];
    $status = $_POST['status'];
    $next_delivery_date = $_POST['next_delivery_date'];
    $sub_id = isset($_POST['sub_id']) ? $_POST['sub_id'] : null;

    if ($sub_id) {
        $stmt = $pdo->prepare("UPDATE clinic_subscriptions SET plan_type = ?, monthly_price = ?, monthly_price_yer = ?, status = ?, next_delivery_date = ? WHERE id = ?");
        if($stmt->execute([$plan_type, $monthly_price, $monthly_price_yer, $status, $next_delivery_date, $sub_id])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث الاشتراك بنجاح!'];
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO clinic_subscriptions (clinic_id, plan_type, monthly_price, monthly_price_yer, status, start_date, next_delivery_date) VALUES (?, ?, ?, ?, ?, CURDATE(), ?)");
        if($stmt->execute([$clinic_id, $plan_type, $monthly_price, $monthly_price_yer, $status, $next_delivery_date])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة الاشتراك بنجاح!'];
        }
    }
    redirect('subscriptions.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM clinic_subscriptions WHERE id = ?");
    if($stmt->execute([$_GET['delete']])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف الاشتراك بنجاح!'];
    }
    redirect('subscriptions.php');
}

// Fetch Clinics for dropdown
$clinics = $pdo->query("SELECT id, clinic_name FROM clinics ORDER BY clinic_name ASC")->fetchAll();

// Fetch Subscriptions
$subscriptions = $pdo->query("
    SELECT cs.*, c.clinic_name, u.full_name as owner_name 
    FROM clinic_subscriptions cs 
    JOIN clinics c ON cs.clinic_id = c.id 
    JOIN users u ON c.user_id = u.id 
    ORDER BY cs.start_date DESC
")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">إدارة اشتراكات العيادات</h4>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#subModal">
            <i class="fas fa-plus-circle me-2"></i> إضافة اشتراك جديد
        </button>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 20px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>العيادة والمالك</th>
                            <th>نوع الباقة</th>
                            <th>المبلغ الشهري</th>
                            <th>الحالة</th>
                            <th>التوصيل القادم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subscriptions as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= $s['clinic_name'] ?></div>
                                    <div class="small text-muted"><?= $s['owner_name'] ?></div>
                                </td>
                                <td><span class="badge bg-info text-white"><?= strtoupper($s['plan_type']) ?></span></td>
                                <td>
                                    <div class="text-primary fw-bold"><?= $s['monthly_price'] ?> $</div>
                                    <div class="small text-muted" style="font-size: 0.7rem;"><?= number_format($s['monthly_price_yer']) ?> YER</div>
                                </td>
                                <td>
                                    <?php if($s['status'] == 'active'): ?>
                                        <span class="badge bg-success shadow-sm">نشط</span>
                                    <?php elseif($s['status'] == 'inactive'): ?>
                                        <span class="badge bg-warning text-dark shadow-sm">غير نشط</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger shadow-sm">ملغي</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small fw-bold"><?= date('Y-m-d', strtotime($s['next_delivery_date'])) ?></div>
                                    <?php 
                                        $days = (strtotime($s['next_delivery_date']) - time()) / (60 * 60 * 24);
                                        if($days <= 3 && $days > 0) echo '<span class="badge bg-danger p-1" style="font-size: 0.6rem;">قريباً جداً</span>';
                                    ?>
                                </td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                        <button class="btn btn-sm btn-white border-0 edit-sub-btn" data-sub='<?= json_encode($s) ?>' title="تعديل">
                                            <i class="fas fa-edit text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-white border-0 delete-sub-btn" data-id="<?= $s['id'] ?>" title="حذف">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($subscriptions)): ?>
                            <tr><td colspan="6" class="py-5 text-muted">لا توجد اشتراكات مسجلة حالياً.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Subscription Modal -->
<div class="modal fade" id="subModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="subModalTitle">إضافة اشتراك جديد</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="sub_id" id="sub_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">العيادة المستفيدة</label>
                        <select name="clinic_id" id="sub_clinic" class="form-select rounded-pill px-3" required>
                            <option value="">اختر العيادة...</option>
                            <?php foreach ($clinics as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['clinic_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">نوع باقة الاشتراك</label>
                        <select name="plan_type" id="sub_plan" class="form-select rounded-pill px-3" required>
                            <option value="basic">أساسية (Basic)</option>
                            <option value="professional">احترافية (Professional)</option>
                            <option value="custom">مخصصة (Custom)</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">المبلغ الشهري ($)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white rounded-start-pill border-end-0 text-muted"><i class="fas fa-dollar-sign"></i></span>
                                <input type="number" step="0.01" name="monthly_price" id="sub_price" class="form-control rounded-end-pill border-start-0 price-input" data-target="sub_price_yer" data-rate="<?= EXCHANGE_RATE ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">المبلغ الشهري (YER)</label>
                            <input type="number" step="1" name="monthly_price_yer" id="sub_price_yer" class="form-control rounded-pill px-3 yer-input" data-target="sub_price" data-rate="<?= EXCHANGE_RATE ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">حالة الاشتراك</label>
                            <select name="status" id="sub_status" class="form-select rounded-pill px-3" required>
                                <option value="active">نشط (Active)</option>
                                <option value="inactive">غير نشط (Inactive)</option>
                                <option value="cancelled">ملغي (Cancelled)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">موعد التوصيل القادم</label>
                            <input type="date" name="next_delivery_date" id="sub_delivery" class="form-control rounded-pill px-3" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_subscription" class="btn btn-primary rounded-pill px-5 shadow">حفظ الاشتراك</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Flash Messages
    <?php if(isset($_SESSION['flash'])): ?>
        showAlert('نجاح!', '<?= $_SESSION['flash']['msg'] ?>', 'success');
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    // Edit Logic
    $('.edit-sub-btn').click(function() {
        const s = $(this).data('sub');
        $('#sub_id').val(s.id);
        $('#sub_clinic').val(s.clinic_id).prop('disabled', true);
        $('#sub_plan').val(s.plan_type);
        $('#sub_price').val(s.monthly_price);
        $('#sub_price_yer').val(s.monthly_price_yer);
        $('#sub_status').val(s.status);
        $('#sub_delivery').val(s.next_delivery_date);
        $('#subModalTitle').text('تعديل اشتراك: ' + s.clinic_name);
        $('#subModal').modal('show');
    });

    // Delete with SweetAlert
    $('.delete-sub-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف الاشتراك؟', 'هل أنت متأكد من حذف هذا الاشتراك من النظام؟', 'نعم، احذفه', function() {
            window.location.href = 'subscriptions.php?delete=' + id;
        });
    });

    // Auto conversion
    $('.price-input').on('input', function() {
        const rate = $(this).data('rate');
        const target = $(this).data('target');
        const val = $(this).val();
        if (val) $('#' + target).val(Math.round(val * rate));
    });

    $('.yer-input').on('input', function() {
        const rate = $(this).data('rate');
        const target = $(this).data('target');
        const val = $(this).val();
        if (val) $('#' + target).val((val / rate).toFixed(2));
    });

    // Reset Modal
    $('#subModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#sub_id').val('');
        $('#sub_clinic').prop('disabled', false);
        $('#subModalTitle').text('إضافة اشتراك جديد');
    });
});
</script>
