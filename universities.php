<?php
include '../includes/config.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'الجامعات والحقائب الدراسية';

// Handle Delete University
if (isset($_GET['delete_uni'])) {
    $id = $_GET['delete_uni'];
    $stmt = $pdo->prepare("DELETE FROM universities WHERE id = ?");
    if($stmt->execute([$id])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف الجامعة بنجاح!'];
    }
    redirect('universities.php');
}

// Handle Delete Kit
if (isset($_GET['delete_kit'])) {
    $id = $_GET['delete_kit'];
    $stmt = $pdo->prepare("DELETE FROM kits WHERE id = ?");
    if($stmt->execute([$id])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف الحقيبة بنجاح!'];
    }
    redirect('universities.php');
}

// Handle Add/Edit Level
if (isset($_POST['save_level'])) {
    $name = cleanInput($_POST['level_name']);
    $id = isset($_POST['level_id']) ? $_POST['level_id'] : null;
    
    if ($id) {
        $stmt = $pdo->prepare("UPDATE levels SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث المستوى بنجاح!'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO levels (name) VALUES (?)");
        $stmt->execute([$name]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة المستوى بنجاح!'];
    }
    redirect('universities.php');
}

// Handle Add/Edit University
if (isset($_POST['save_uni'])) {
    $name = cleanInput($_POST['name']);
    $city = cleanInput($_POST['city']);
    $id = isset($_POST['uni_id']) ? $_POST['uni_id'] : null;
    
    if ($id) {
        $stmt = $pdo->prepare("UPDATE universities SET name = ?, city = ? WHERE id = ?");
        $stmt->execute([$name, $city, $id]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث بيانات الجامعة بنجاح!'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO universities (name, city) VALUES (?, ?)");
        $stmt->execute([$name, $city]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة الجامعة بنجاح!'];
    }
    redirect('universities.php');
}

// Handle Add/Edit Kit with Manual Subject
if (isset($_POST['save_kit'])) {
    $university_id = $_POST['university_id'];
    $level_id = $_POST['level_id'];
    $subject_name = cleanInput($_POST['subject_name']);
    $kit_name = cleanInput($_POST['kit_name']);
    $price = $_POST['price'];
    $price_yer = $_POST['price_yer'];
    $is_approved = isset($_POST['is_approved']) ? 1 : 0;
    $kit_id = isset($_POST['kit_id']) ? $_POST['kit_id'] : null;

    // Check if subject exists, else create it
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE university_id = ? AND level_id = ? AND name = ?");
    $stmt->execute([$university_id, $level_id, $subject_name]);
    $subject = $stmt->fetch();

    if ($subject) {
        $subject_id = $subject['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO subjects (university_id, level_id, name) VALUES (?, ?, ?)");
        $stmt->execute([$university_id, $level_id, $subject_name]);
        $subject_id = $pdo->lastInsertId();
    }

    if ($kit_id) {
        $stmt = $pdo->prepare("UPDATE kits SET subject_id = ?, name = ?, price_package = ?, price_package_yer = ?, is_approved_by_students = ? WHERE id = ?");
        $stmt->execute([$subject_id, $kit_name, $price, $price_yer, $is_approved, $kit_id]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث بيانات الحقيبة بنجاح!'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO kits (subject_id, name, price_package, price_package_yer, is_approved_by_students) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$subject_id, $kit_name, $price, $price_yer, $is_approved]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة الحقيبة بنجاح!'];
    }
    redirect('universities.php');
}

// Handle Delete Level
if (isset($_GET['delete_level'])) {
    $stmt = $pdo->prepare("DELETE FROM levels WHERE id = ?");
    if($stmt->execute([$_GET['delete_level']])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف المستوى بنجاح!'];
    }
    redirect('universities.php');
}

$universities = $pdo->query("SELECT * FROM universities ORDER BY name ASC")->fetchAll();
$levels = $pdo->query("SELECT * FROM levels ORDER BY id ASC")->fetchAll();
$kits = $pdo->query("SELECT k.*, s.name as sub_name, s.level_id, s.university_id, u.name as uni_name FROM kits k JOIN subjects s ON k.subject_id = s.id JOIN universities u ON s.university_id = u.id ORDER BY k.id DESC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">الجامعات والـ Kits</h4>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#kitModal">
            <i class="fas fa-plus-circle me-2"></i> إضافة Kit جديدة
        </button>
    </div>

    <div class="row">
        <!-- Sidebar Management -->
        <div class="col-lg-4">
            <!-- Universities Card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">إدارة الجامعات</h5>
                    <button class="btn btn-sm btn-light border" onclick="openUniModal()"><i class="fas fa-plus text-primary"></i></button>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($universities as $u): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-4 py-3">
                                <div>
                                    <div class="fw-bold text-dark"><?= $u['name'] ?></div>
                                    <div class="small text-muted"><?= $u['city'] ?></div>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm text-primary edit-uni-btn" data-id="<?= $u['id'] ?>" data-name="<?= $u['name'] ?>" data-city="<?= $u['city'] ?>"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm text-danger delete-uni-btn" data-id="<?= $u['id'] ?>"><i class="fas fa-trash"></i></button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        <?php if (empty($universities)): ?>
                            <li class="list-group-item text-center py-4 text-muted small">لا توجد جامعات مسجلة.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Levels Card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">المستويات الدراسية</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" class="input-group mb-3 shadow-sm rounded-pill overflow-hidden">
                        <input type="text" name="level_name" class="form-control border-0 px-3" placeholder="أضف مستوى جديد..." required>
                        <button type="submit" name="save_level" class="btn btn-primary border-0 px-3"><i class="fas fa-plus"></i></button>
                    </form>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($levels as $l): ?>
                            <div class="badge bg-light text-dark border p-2 d-flex align-items-center gap-2">
                                <span><?= $l['name'] ?></span>
                                <div class="d-flex">
                                    <i class="fas fa-edit text-primary cursor-pointer edit-level-btn" style="font-size: 0.7rem;" data-id="<?= $l['id'] ?>" data-name="<?= $l['name'] ?>"></i>
                                    <i class="fas fa-times text-danger cursor-pointer delete-level-btn ms-1" style="font-size: 0.7rem;" data-id="<?= $l['id'] ?>"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kits List -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">الحقائب الدراسية المتاحة</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>الجامعة والمستوى</th>
                                    <th>اسم الحقيبة (Kit)</th>
                                    <th>السعر</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kits as $k): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $k['uni_name'] ?></div>
                                            <div class="small text-muted"><?= $k['sub_name'] ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= $k['name'] ?></span></td>
                                        <td>
                                            <div class="text-primary fw-bold"><?= $k['price_package'] ?> $</div>
                                            <div class="small text-muted" style="font-size: 0.7rem;"><?= number_format($k['price_package_yer']) ?> YER</div>
                                        </td>
                                        <td>
                                            <?php if($k['is_approved_by_students']): ?>
                                                <span class="badge bg-success shadow-sm"><i class="fas fa-check-circle me-1"></i>معتمد</span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                                <a href="kit_items.php?id=<?= $k['id'] ?>" class="btn btn-sm btn-white border-0" title="إدارة المحتويات">
                                                    <i class="fas fa-list-ul text-info"></i>
                                                </a>
                                                <button class="btn btn-sm btn-white border-0 edit-kit-btn" data-kit='<?= json_encode($k) ?>' title="تعديل">
                                                    <i class="fas fa-edit text-primary"></i>
                                                </button>
                                                <button class="btn btn-sm btn-white border-0 delete-kit-btn" data-id="<?= $k['id'] ?>" title="حذف">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($kits)): ?>
                                    <tr><td colspan="5" class="py-5 text-muted">لا توجد حقائب مسجلة حتى الآن.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- University Modal -->
<div class="modal fade" id="uniModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="uniModalTitle">إضافة جامعة جديدة</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="uni_id" id="uni_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم الجامعة</label>
                        <input type="text" name="name" id="uni_name" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">المدينة</label>
                        <input type="text" name="city" id="uni_city" class="form-control rounded-pill px-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_uni" class="btn btn-primary rounded-pill px-5 shadow">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Kit Modal -->
<div class="modal fade" id="kitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="kitModalTitle">إضافة Kit جديدة</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="kit_id" id="kit_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الجامعة</label>
                            <select name="university_id" id="kit_uni" class="form-select rounded-pill px-3" required>
                                <option value="">اختر الجامعة...</option>
                                <?php foreach ($universities as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">المستوى</label>
                            <select name="level_id" id="kit_level" class="form-select rounded-pill px-3" required>
                                <option value="">اختر المستوى...</option>
                                <?php foreach ($levels as $l): ?>
                                    <option value="<?= $l['id'] ?>"><?= $l['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">اسم المادة</label>
                            <input type="text" name="subject_name" id="kit_subject" class="form-control rounded-pill px-3" placeholder="مثال: Operative" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">اسم الـ Kit</label>
                            <input type="text" name="kit_name" id="kit_name" class="form-control rounded-pill px-3" placeholder="مثال: Full Kit" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">سعر الباقة ($)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white rounded-start-pill border-end-0 text-muted"><i class="fas fa-dollar-sign"></i></span>
                                <input type="number" step="0.01" name="price" id="kit_price" class="form-control rounded-end-pill border-start-0 price-input" data-target="kit_price_yer" data-rate="<?= EXCHANGE_RATE ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">سعر الباقة (YER)</label>
                            <input type="number" step="1" name="price_yer" id="kit_price_yer" class="form-control rounded-pill px-3 yer-input" data-target="kit_price" data-rate="<?= EXCHANGE_RATE ?>" required>
                        </div>
                    </div>
                    <div class="form-check form-switch card p-3 ps-5 border shadow-none mb-0 mt-2">
                        <input type="checkbox" name="is_approved" id="kit_approved" class="form-check-input">
                        <label class="form-check-label fw-bold">معتمد من قبل الطلاب (Approved by Students)</label>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_kit" class="btn btn-primary rounded-pill px-5 shadow">حفظ الحقيبة</button>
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

    // University Logic
    window.openUniModal = function() {
        $('#uni_id').val('');
        $('#uniModal').find('form').trigger('reset');
        $('#uniModalTitle').text('إضافة جامعة جديدة');
        $('#uniModal').modal('show');
    };

    $('.edit-uni-btn').click(function() {
        $('#uni_id').val($(this).data('id'));
        $('#uni_name').val($(this).data('name'));
        $('#uni_city').val($(this).data('city'));
        $('#uniModalTitle').text('تعديل بيانات الجامعة');
        $('#uniModal').modal('show');
    });

    $('.delete-uni-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف الجامعة؟', 'سيتم حذف جميع المواد والحقائب المرتبطة بهذه الجامعة!', 'نعم، احذفها', function() {
            window.location.href = 'universities.php?delete_uni=' + id;
        });
    });

    // Level Logic
    $('.edit-level-btn').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: 'تعديل المستوى',
            input: 'text',
            inputValue: name,
            showCancelButton: true,
            confirmButtonText: 'حفظ',
            cancelButtonText: 'إلغاء',
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                const form = $('<form method="POST"></form>');
                form.append(`<input type="hidden" name="level_id" value="${id}">`);
                form.append(`<input type="hidden" name="level_name" value="${result.value}">`);
                form.append(`<input type="hidden" name="save_level" value="1">`);
                $('body').append(form);
                form.submit();
            }
        });
    });

    $('.delete-level-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف المستوى؟', 'هل أنت متأكد من حذف هذا المستوى الدراسي؟', 'نعم، احذفه', function() {
            window.location.href = 'universities.php?delete_level=' + id;
        });
    });

    // Kit Logic
    $('.edit-kit-btn').click(function() {
        const kit = $(this).data('kit');
        $('#kit_id').val(kit.id);
        $('#kit_uni').val(kit.university_id);
        $('#kit_level').val(kit.level_id);
        $('#kit_subject').val(kit.sub_name);
        $('#kit_name').val(kit.name);
        $('#kit_price').val(kit.price_package);
        $('#kit_price_yer').val(kit.price_package_yer);
        $('#kit_approved').prop('checked', kit.is_approved_by_students == 1);
        $('#kitModalTitle').text('تعديل الحقيبة: ' + kit.name);
        $('#kitModal').modal('show');
    });

    $('.delete-kit-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف الحقيبة؟', 'هل أنت متأكد من حذف هذه الحقيبة بالكامل؟', 'نعم، احذفها', function() {
            window.location.href = 'universities.php?delete_kit=' + id;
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

    // Reset Modals on hide
    $('#kitModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#kit_id').val('');
        $('#kitModalTitle').text('إضافة Kit جديدة');
    });
});
</script>

<style>
.cursor-pointer { cursor: pointer; }
.badge .fas:hover { opacity: 0.8; }
</style>
