<?php
include '../includes/config.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'إدارة الإعلانات';

// Handle Add/Delete Ad
if (isset($_POST['add_ad'])) {
    $title = cleanInput($_POST['title']);
    $link = cleanInput($_POST['link']);
    $position = $_POST['position'];
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'ad_' . time() . '.' . $ext;
        
        // Ensure directory exists
        if (!is_dir('../uploads/ads/')) {
            mkdir('../uploads/ads/', 0777, true);
        }
        
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/ads/' . $image_name);
    }
    
    if (isset($_POST['ad_id']) && !empty($_POST['ad_id'])) {
        // Update
        $sql = "UPDATE ads SET title=?, link_url=?, position=?";
        $params = [$title, $link, $position];
        if ($image_name) {
            $sql .= ", image_url=?";
            $params[] = $image_name;
        }
        $sql .= " WHERE id=?";
        $params[] = $_POST['ad_id'];
        $stmt = $pdo->prepare($sql);
        if($stmt->execute($params)) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث الإعلان بنجاح!'];
        }
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO ads (title, link_url, image_url, position) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$title, $link, $image_name, $position])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة الإعلان بنجاح!'];
        }
    }
    redirect('ads.php');
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM ads WHERE id = ?");
    if($stmt->execute([$_GET['delete']])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف الإعلان بنجاح!'];
    }
    redirect('ads.php');
}

$ads = $pdo->query("SELECT * FROM ads ORDER BY id DESC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar mb-4 d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">إدارة الإعلانات</h4>
        </div>
        <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addAdModal">
            <i class="fas fa-plus-circle me-1"></i> إضافة إعلان جديد
        </button>
    </div>

    <div class="row">
        <?php foreach ($ads as $ad): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden position-relative">
                    <div class="position-relative">
                        <img src="../uploads/ads/<?= $ad['image_url'] ?: 'ad_default.png' ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 m-2 badge bg-primary shadow-sm">
                            <?= $ad['position'] == 'home' ? 'الرئيسية' : ($ad['position'] == 'shop' ? 'المتجر' : 'الحقائب') ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold mb-2 text-dark"><?= $ad['title'] ?></h5>
                        <div class="text-muted small mb-3 text-truncate">
                            <i class="fas fa-link me-1 text-primary"></i> <?= $ad['link_url'] ?>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-light border flex-grow-1 edit-ad-btn" data-ad='<?= json_encode($ad) ?>'>
                                <i class="fas fa-edit text-primary me-1"></i> تعديل
                            </button>
                            <button class="btn btn-sm btn-light border delete-ad-btn" data-id="<?= $ad['id'] ?>">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($ads)): ?>
            <div class="col-12 text-center py-5">
                <div class="text-muted mb-3 opacity-25"><i class="fas fa-ad fa-5x"></i></div>
                <h5 class="text-muted">لا توجد إعلانات حالياً</h5>
                <p class="small text-muted">ابدأ بإضافة أول إعلان لظهوره في المنصة</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Ad Modal -->
<div class="modal fade" id="addAdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 bg-light p-4">
                    <h5 class="modal-title fw-bold" id="adModalTitle">إضافة إعلان جديد</h5>
                    <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="ad_id" id="ad_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">عنوان الإعلان</label>
                        <input type="text" name="title" id="ad_title" class="form-control bg-light border-0 p-3" placeholder="مثال: عرض الصيف الخاص" required style="border-radius: 12px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">رابط الإعلان (URL)</label>
                        <input type="url" name="link" id="ad_link" class="form-control bg-light border-0 p-3" placeholder="https://..." required style="border-radius: 12px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">مكان الظهور</label>
                        <select name="position" id="ad_position" class="form-select bg-light border-0 p-3" style="border-radius: 12px;">
                            <option value="home">الصفحة الرئيسية</option>
                            <option value="shop">المتجر</option>
                            <option value="kit">صفحات الحقائب الجامعية</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">صورة الإعلان</label>
                        <input type="file" name="image" id="ad_image" class="form-control bg-light border-0 p-3" style="border-radius: 12px;">
                        <div class="form-text text-muted small mt-2">يفضل استخدام صور عالية الجودة.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_ad" class="btn btn-primary rounded-pill px-4 shadow-sm">حفظ الإعلان</button>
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

    // Edit Ad Logic
    $('.edit-ad-btn').click(function() {
        const ad = $(this).data('ad');
        $('#ad_id').val(ad.id);
        $('#ad_title').val(ad.title);
        $('#ad_link').val(ad.link_url);
        $('#ad_position').val(ad.position);
        $('#adModalTitle').text('تعديل الإعلان');
        $('#ad_image').prop('required', false);
        $('#addAdModal').modal('show');
    });

    // Reset Modal on Hide
    $('#addAdModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#ad_id').val('');
        $('#adModalTitle').text('إضافة إعلان جديد');
        $('#ad_image').prop('required', true);
    });

    // Delete Confirmation
    $('.delete-ad-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف الإعلان؟', 'هل أنت متأكد من حذف هذا الإعلان بشكل نهائي؟', 'نعم، احذفه', function() {
            window.location.href = 'ads.php?delete=' + id;
        });
    });
});
</script>
