<?php
include '../includes/config.php';

// Auth check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'إدارة المستخدمين';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Prevent self-deletion
    if ($id == $_SESSION['user_id']) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'لا يمكنك حذف حسابك الحالي!'];
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if($stmt->execute([$id])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف المستخدم بنجاح!'];
        }
    }
    redirect('users.php');
}

// Handle Add/Edit User
if (isset($_POST['save_user'])) {
    $name = cleanInput($_POST['full_name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $role = $_POST['role'];
    $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
    
    if ($user_id) {
        // Update
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?";
        $params = [$name, $email, $phone, $role];
        if (!empty($_POST['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id = ?";
        $params[] = $user_id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث بيانات المستخدم بنجاح!'];
    } else {
        // Add
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $password, $role]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة المستخدم بنجاح!'];
    }
    redirect('users.php');
}

// Fetch Users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">إدارة المستخدمين</h4>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="fas fa-user-plus me-2"></i> إضافة مستخدم جديد
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>المستخدم</th>
                            <th>التواصل</th>
                            <th>الدور</th>
                            <th>تاريخ الانضمام</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="bg-light rounded-circle p-2 me-2 d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-bold text-dark"><?= $u['full_name'] ?></div>
                                            <div class="small text-muted"><?= $u['email'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark"><?= $u['phone'] ?: '-' ?></div>
                                    <?php if($u['phone']): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $u['phone']) ?>" target="_blank" class="text-success small text-decoration-none">
                                            <i class="fab fa-whatsapp me-1"></i>واتساب
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($u['role'] == 'admin'): ?>
                                        <span class="badge bg-danger">مدير نظام</span>
                                    <?php elseif($u['role'] == 'clinic'): ?>
                                        <span class="badge bg-primary">عيادة</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">طالب</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="text-muted small"><?= date('Y-m-d', strtotime($u['created_at'])) ?></span></td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white">
                                        <button class="btn btn-sm btn-white border-0 edit-user-btn" data-user='<?= json_encode($u) ?>' title="تعديل">
                                            <i class="fas fa-edit text-primary"></i>
                                        </button>
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <button class="btn btn-sm btn-white border-0 delete-user-btn" data-id="<?= $u['id'] ?>" title="حذف">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-white border-0 disabled" title="لا يمكنك حذف نفسك">
                                                <i class="fas fa-trash text-muted"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="userModalTitle">إضافة مستخدم جديد</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">الاسم الكامل</label>
                        <input type="text" name="full_name" id="user_name" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">البريد الإلكتروني</label>
                        <input type="email" name="email" id="user_email" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم الهاتف</label>
                        <input type="text" name="phone" id="user_phone" class="form-control rounded-pill px-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">كلمة المرور</label>
                        <input type="password" name="password" id="user_password" class="form-control rounded-pill px-3" placeholder="اتركه فارغاً للحفاظ على القديمة عند التعديل">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">الدور في المنصة</label>
                        <select name="role" id="user_role" class="form-select rounded-pill px-3">
                            <option value="student">طالب (Student)</option>
                            <option value="clinic">عيادة (Clinic)</option>
                            <option value="admin">مسؤول (Admin)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_user" class="btn btn-primary rounded-pill px-5 shadow">حفظ المستخدم</button>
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
        showAlert('<?= $_SESSION['flash']['type'] == "success" ? "نجاح!" : "تنبيه!" ?>', '<?= $_SESSION['flash']['msg'] ?>', '<?= $_SESSION['flash']['type'] ?>');
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    // Edit User
    $('.edit-user-btn').click(function() {
        const u = $(this).data('user');
        $('#user_id').val(u.id);
        $('#user_name').val(u.full_name);
        $('#user_email').val(u.email);
        $('#user_phone').val(u.phone);
        $('#user_role').val(u.role);
        $('#userModalTitle').text('تعديل بيانات: ' + u.full_name);
        $('#user_password').prop('required', false);
        $('#userModal').modal('show');
    });

    // Delete User
    $('.delete-user-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف المستخدم؟', 'سيتم حذف حساب هذا المستخدم وجميع بياناته المرتبطة!', 'نعم، احذفه', function() {
            window.location.href = 'users.php?delete=' + id;
        });
    });

    // Reset Modal
    $('#userModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#user_id').val('');
        $('#userModalTitle').text('إضافة مستخدم جديد');
        $('#user_password').prop('required', true);
    });
});
</script>
