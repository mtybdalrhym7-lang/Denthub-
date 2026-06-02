<?php
include '../includes/config.php';

// Auth check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'إدارة التصنيفات';

// Handle Add/Edit
if (isset($_POST['save_cat'])) {
    $name = cleanInput($_POST['name']);
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    
    // تحويل المسافات إلى شرطات مع الحفاظ على الحروف العربية
    $slug = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $name);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    $slug = trim($slug, '-');
    
    if ($id) {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
        if($stmt->execute([$name, $slug, $id])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث التصنيف بنجاح!'];
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        if($stmt->execute([$name, $slug])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة التصنيف بنجاح!'];
        }
    }
    redirect('categories.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if($stmt->execute([$_GET['delete']])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف التصنيف بنجاح!'];
    }
    redirect('categories.php');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">إدارة التصنيفات</h4>
        </div>
        <div class="text-muted small">إجمالي التصنيفات: <?= count($categories) ?></div>
    </div>

    <div class="row">
        <!-- Add Form -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">إضافة تصنيف جديد</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">اسم التصنيف</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" placeholder="مثال: أدوات حفر" required>
                        </div>
                        <button type="submit" name="save_cat" class="btn btn-primary w-100 rounded-pill shadow">
                            <i class="fas fa-plus-circle me-2"></i> إضافة التصنيف
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Table -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>اسم التصنيف</th>
                                    <th>الرابط المختصر (Slug)</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?= $cat['name'] ?></td>
                                        <td><code class="text-muted"><?= $cat['slug'] ?></code></td>
                                        <td>
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white">
                                                <button class="btn btn-sm btn-white border-0 edit-btn" 
                                                        data-id="<?= $cat['id'] ?>" 
                                                        data-name="<?= $cat['name'] ?>" title="تعديل">
                                                    <i class="fas fa-edit text-primary"></i>
                                                </button>
                                                <button class="btn btn-sm btn-white border-0 delete-cat-btn" data-id="<?= $cat['id'] ?>" title="حذف">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($categories)): ?>
                                    <tr><td colspan="3" class="py-5 text-muted">لا توجد تصنيفات مسجلة حتى الآن.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold">تعديل التصنيف</h5>
                <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-0">
                        <label class="form-label fw-bold">اسم التصنيف الجديد</label>
                        <input type="text" name="name" id="edit-name" class="form-control rounded-pill px-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_cat" class="btn btn-primary rounded-pill px-5 shadow">حفظ التغييرات</button>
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
    $('.edit-btn').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#edit-id').val(id);
        $('#edit-name').val(name);
        new bootstrap.Modal(document.getElementById('editModal')).show();
    });

    // Delete with SweetAlert
    $('.delete-cat-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف التصنيف؟', 'سيتم حذف هذا التصنيف، وقد تظهر المنتجات المرتبطة به بدون تصنيف!', 'نعم، احذفه', function() {
            window.location.href = 'categories.php?delete=' + id;
        });
    });
});
</script>
