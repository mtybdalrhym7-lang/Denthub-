<?php
include '../includes/config.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('universities.php');
}

$kit_id = $_GET['id'];
$page_title = "محتويات الحقيبة";

// Fetch Kit Info
$stmt = $pdo->prepare("SELECT k.*, s.name as sub_name FROM kits k JOIN subjects s ON k.subject_id = s.id WHERE k.id = ?");
$stmt->execute([$kit_id]);
$kit = $stmt->fetch();

if (!$kit) {
    redirect('universities.php');
}

// Handle Add/Edit Item
if (isset($_POST['save_item'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $item_id = isset($_POST['item_id']) ? $_POST['item_id'] : null;
    
    if ($item_id) {
        // Edit existing
        $stmt = $pdo->prepare("UPDATE kit_items SET product_id = ?, quantity = ? WHERE id = ?");
        if($stmt->execute([$product_id, $quantity, $item_id])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث الكمية بنجاح!'];
        }
    } else {
        // Add or Update if exists
        $stmt = $pdo->prepare("SELECT id FROM kit_items WHERE kit_id = ? AND product_id = ?");
        $stmt->execute([$kit_id, $product_id]);
        $existing = $stmt->fetch();
        if ($existing) {
            $stmt = $pdo->prepare("UPDATE kit_items SET quantity = quantity + ? WHERE id = ?");
            if($stmt->execute([$quantity, $existing['id']])) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث كمية المنتج الموجود مسبقاً!'];
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO kit_items (kit_id, product_id, quantity) VALUES (?, ?, ?)");
            if($stmt->execute([$kit_id, $product_id, $quantity])) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إضافة المنتج للحقيبة بنجاح!'];
            }
        }
    }
    redirect('kit_items.php?id=' . $kit_id);
}

// Handle Delete Item
if (isset($_GET['delete_item'])) {
    $stmt = $pdo->prepare("DELETE FROM kit_items WHERE id = ?");
    if($stmt->execute([$_GET['delete_item']])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم إزالة المنتج من الحقيبة!'];
    }
    redirect('kit_items.php?id=' . $kit_id);
}

// Fetch Kit Items
$stmt = $pdo->prepare("SELECT ki.*, p.name as p_name, p.price, p.image as p_image FROM kit_items ki JOIN products p ON ki.product_id = p.id WHERE ki.kit_id = ?");
$stmt->execute([$kit_id]);
$items = $stmt->fetchAll();

// Fetch All Products for the dropdown
$products = $pdo->query("SELECT id, name, price FROM products ORDER BY name ASC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar mb-4 d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <nav aria-label="breadcrumb" class="mb-0">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="universities.php" class="text-decoration-none">إدارة الجامعات</a></li>
                    <li class="breadcrumb-item active fw-bold text-dark">حقيبة: <?= $kit['name'] ?></li>
                </ol>
            </nav>
        </div>
        <div class="badge bg-primary rounded-pill px-3 py-2 shadow-sm">سعر الباقة: <?= $kit['price_package'] ?> $</div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold text-dark" id="formTitle"><i class="fas fa-plus-circle me-2 text-primary"></i>إضافة أداة للحقيبة</h5>
                </div>
                <div class="card-body">
                    <form method="POST" id="itemForm">
                        <input type="hidden" name="item_id" id="item_id">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">اختر الأداة</label>
                            <select name="product_id" id="product_id" class="form-select bg-light border-0 p-3" required style="border-radius: 12px;">
                                <option value="" disabled selected>-- اختر منتج --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>"><?= $p['name'] ?> (<?= $p['price'] ?> $)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">الكمية</label>
                            <div class="input-group bg-light rounded-4 overflow-hidden" style="border-radius: 12px;">
                                <button type="button" class="btn btn-light border-0 px-3" onclick="decrementQty()"><i class="fas fa-minus small"></i></button>
                                <input type="number" name="quantity" id="quantity" class="form-control bg-light border-0 text-center fw-bold" value="1" min="1" required>
                                <button type="button" class="btn btn-light border-0 px-3" onclick="incrementQty()"><i class="fas fa-plus small"></i></button>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="save_item" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">حفظ الأداة في الحقيبة</button>
                            <button type="button" id="resetForm" class="btn btn-light rounded-pill py-2 text-muted d-none">إلغاء التعديل</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-info bg-opacity-10" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3 text-info">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <h6 class="fw-bold mb-0">نصيحة تقنية</h6>
                    </div>
                    <p class="small text-dark mb-0 opacity-75" style="line-height: 1.6;">
                        مجموع أسعار الأدوات الفردية يساعدك في حساب نسبة الخصم التي تقدمها في "سعر الباقة" النهائي.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2 text-primary"></i>المحتويات الحالية</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start ps-4">الأداة</th>
                                <th>السعر الفردي</th>
                                <th>الكمية</th>
                                <th>الإجمالي</th>
                                <th>الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $calc_total = 0;
                            foreach ($items as $item): 
                                $sub = $item['price'] * $item['quantity'];
                                $calc_total += $sub;
                            ?>
                                <tr>
                                    <td class="text-start ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-3 overflow-hidden me-3 shadow-sm border" style="width: 40px; height: 40px;">
                                                <img src="../uploads/products/<?= $item['p_image'] ?: 'default_product.png' ?>" class="w-100 h-100 object-fit-cover">
                                            </div>
                                            <span class="fw-bold text-dark"><?= $item['p_name'] ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border-0 fw-normal p-2"><?= $item['price'] ?> $</span></td>
                                    <td><span class="fw-bold fs-6"><?= $item['quantity'] ?></span></td>
                                    <td><span class="text-primary fw-bold"><?= $sub ?> $</span></td>
                                    <td>
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white">
                                            <button class="btn btn-sm btn-white border-0 edit-item-btn" 
                                                    data-id="<?= $item['id'] ?>" 
                                                    data-product="<?= $item['product_id'] ?>" 
                                                    data-quantity="<?= $item['quantity'] ?>"
                                                    title="تعديل">
                                                <i class="fas fa-edit text-primary"></i>
                                            </button>
                                            <button class="btn btn-sm btn-white border-0 delete-item-btn" 
                                                    data-id="<?= $item['id'] ?>" 
                                                    title="حذف">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($items)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">لا توجد أدوات في هذه الحقيبة بعد.</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end pe-4">إجمالي قيمة الأدوات الفردية:</td>
                                <td colspan="2" class="text-primary fs-5"><?= $calc_total ?> $</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25">
                <p class="small text-warning-emphasis mb-0 text-center fw-bold">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    سعر الباقة المعتمد للبيع هو <span class="badge bg-warning text-dark"><?= $kit['price_package'] ?> $</span>
                </p>
            </div>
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

    // Edit Item Logic
    $('.edit-item-btn').click(function() {
        const id = $(this).data('id');
        const product = $(this).data('product');
        const qty = $(this).data('quantity');
        
        $('#item_id').val(id);
        $('#product_id').val(product).trigger('change');
        $('#quantity').val(qty);
        $('#formTitle').html('<i class="fas fa-edit me-2 text-primary"></i>تعديل الكمية');
        $('#resetForm').removeClass('d-none');
        $('html, body').animate({ scrollTop: 0 }, 'slow');
    });

    // Reset Form
    $('#resetForm').click(function() {
        $('#itemForm').trigger('reset');
        $('#item_id').val('');
        $('#formTitle').html('<i class="fas fa-plus-circle me-2 text-primary"></i>إضافة أداة للحقيبة');
        $(this).addClass('d-none');
    });

    // Delete Confirmation
    $('.delete-item-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('إزالة من الحقيبة؟', 'هل أنت متأكد من إزالة هذه الأداة من الحقيبة؟', 'نعم، أزلها', function() {
            window.location.href = 'kit_items.php?id=<?= $kit_id ?>&delete_item=' + id;
        });
    });
});

function incrementQty() {
    const input = document.getElementById('quantity');
    input.value = parseInt(input.value) + 1;
}

function decrementQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
