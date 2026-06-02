<?php
include 'includes/config.php';
$pageTitle = "الملف الشخصي";

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

// Fetch User Info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = cleanInput($_POST['full_name']);
    $phone = cleanInput($_POST['phone']);
    
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
    if ($stmt->execute([$full_name, $phone, $user_id])) {
        $_SESSION['user_name'] = $full_name;
        $message = "تم تحديث البيانات بنجاح!";
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> تعديل الملف الشخصي</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= $message ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="full_name" class="form-control" value="<?= $user['full_name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني (لا يمكن تغييره)</label>
                            <input type="email" class="form-control bg-light" value="<?= $user['email'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">نوع الحساب</label>
                            <input type="text" class="form-control bg-light" value="<?= $user['role'] == 'student' ? 'طالب' : 'عيادة' ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">حفظ التغييرات</button>
                    </form>
                    
                    <hr class="my-4">
                    <div class="text-center">
                        <a href="orders.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-shopping-bag me-1"></i> عرض طلباتي</a>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm ms-2"><i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
