<?php
include '../includes/config.php';

// Auth check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'إدارة المنتجات';

// Handle Delete (Updated with safe deletion)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف المنتج بنجاح!'];
    }
    redirect('products.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $price_yer = $_POST['price_yer'];
    $stock = $_POST['stock'];
    $is_original = isset($_POST['is_original']) ? 1 : 0;
    $is_recommended = isset($_POST['is_recommended']) ? 1 : 0;
    $description = cleanInput($_POST['description']);
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/products/' . $image_name);
    }

    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Update
        $sql = "UPDATE products SET name=?, category_id=?, price=?, price_yer=?, stock=?, is_original=?, is_recommended=?, description=?";
        $params = [$name, $category_id, $price, $price_yer, $stock, $is_original, $is_recommended, $description];
        if ($image_name) {
            $sql .= ", image=?";
            $params[] = $image_name;
        }
        $sql .= " WHERE id=?";
        $params[] = $_POST['product_id'];
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث المنتج بنجاح!'];
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO products (name, category_id, price, price_yer, stock, is_original, is_recommended, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category_id, $price, $price_yer, $stock, $is_original, $is_recommended, $description, $image_name]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة المنتج بنجاح!'];
    }
    redirect('products.php');
}

// Fetch Products
$products = $pdo->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">إدارة المنتجات</h4>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus-circle me-2"></i> إضافة منتج جديد
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th width="80">الصورة</th>
                            <th>الاسم</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>النوع</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <img src="../uploads/products/<?= $p['image'] ?: 'default.png' ?>" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="fw-bold"><?= $p['name'] ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $p['cat_name'] ?></span></td>
                                <td>
                                    <div class="text-primary fw-bold"><?= $p['price'] ?> $</div>
                                    <div class="small text-muted" style="font-size: 0.7rem;"><?= number_format($p['price_yer']) ?> YER</div>
                                </td>
                                <td>
                                    <?php if($p['stock'] <= 5): ?>
                                        <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i><?= $p['stock'] ?></span>
                                    <?php else: ?>
                                        <span class="text-dark"><?= $p['stock'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $p['is_original'] ? 'bg-info' : 'bg-secondary' ?>"><?= $p['is_original'] ? 'أصلي' : 'تجاري' ?></span>
                                    <?php if ($p['is_recommended']): ?>
                                        <div class="mt-1"><span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i>موصى به</span></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                        <button class="btn btn-sm btn-white edit-btn" data-product='<?= json_encode($p) ?>' title="تعديل">
                                            <i class="fas fa-edit text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-white delete-btn" data-id="<?= $p['id'] ?>" title="حذف">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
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

<!-- Add/Edit Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="modalTitle">إضافة منتج جديد</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="product_id" id="product_id">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">اسم المنتج</label>
                                <input type="text" name="name" id="p_name" class="form-control rounded-pill px-3" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">التصنيف</label>
                                <select name="category_id" id="p_cat" class="form-select rounded-pill px-3" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">السعر ($)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white rounded-start-pill border-end-0 text-muted"><i class="fas fa-dollar-sign"></i></span>
                                        <input type="number" step="0.01" name="price" id="p_price" class="form-control rounded-end-pill border-start-0 price-input" data-target="p_price_yer" data-rate="<?= EXCHANGE_RATE ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">السعر (YER)</label>
                                    <input type="number" step="1" name="price_yer" id="p_price_yer" class="form-control rounded-pill px-3 yer-input" data-target="p_price" data-rate="<?= EXCHANGE_RATE ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3 text-center">
                                <label class="form-label fw-bold d-block">صورة المنتج</label>
                                <div class="position-relative d-inline-block">
                                    <img id="imgPreview" src="../uploads/products/default.png" class="rounded-4 shadow-sm mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                                    <label for="p_image" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle p-2 shadow">
                                        <i class="fas fa-camera"></i>
                                    </label>
                                    <input type="file" name="image" id="p_image" class="d-none" accept="image/*">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">المخزون</label>
                                <input type="number" name="stock" id="p_stock" class="form-control rounded-pill px-3" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check form-switch card p-2 ps-5 border shadow-none mb-0">
                                <input type="checkbox" name="is_original" id="p_original" class="form-check-input" checked>
                                <label class="form-check-label fw-bold">منتج أصلي</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch card p-2 ps-5 border shadow-none mb-0">
                                <input type="checkbox" name="is_recommended" id="p_recommended" class="form-check-input">
                                <label class="form-check-label fw-bold">موصى به للطلاب</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">الوصف المختصر</label>
                        <textarea name="description" id="p_desc" class="form-control rounded-4" rows="3" placeholder="اكتب تفاصيل المنتج هنا..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">حفظ المنتج</button>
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

    // Edit Button Logic
    $('.edit-btn').click(function() {
        const p = $(this).data('product');
        $('#product_id').val(p.id);
        $('#p_name').val(p.name);
        $('#p_cat').val(p.category_id);
        $('#p_price').val(p.price);
        $('#p_price_yer').val(p.price_yer);
        $('#p_stock').val(p.stock);
        $('#p_original').prop('checked', p.is_original == 1);
        $('#p_recommended').prop('checked', p.is_recommended == 1);
        $('#p_desc').val(p.description);
        
        const imgSrc = p.image ? '../uploads/products/' + p.image : '../uploads/products/default.png';
        $('#imgPreview').attr('src', imgSrc);
        
        $('#modalTitle').text('تعديل المنتج: ' + p.name);
        $('#addProductModal').modal('show');
    });

    // Delete Button with SweetAlert
    $('.delete-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('هل أنت متأكد؟', 'سيتم حذف هذا المنتج بشكل نهائي من النظام!', 'نعم، احذفه', function() {
            window.location.href = 'products.php?delete=' + id;
        });
    });

    // Image Preview
    $('#p_image').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                $('#imgPreview').attr('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // Auto conversion USD <-> YER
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

    // Reset Modal on hide
    $('#addProductModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#product_id').val('');
        $('#imgPreview').attr('src', '../uploads/products/default.png');
        $('#modalTitle').text('إضافة منتج جديد');
    });
});
</script>
