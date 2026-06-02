<?php
include '../includes/config.php';

// Auth check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    redirect('../login.php');
}

$page_title = 'النظام المحاسبي المتكامل';

// Handle Add/Edit Transaction
if (isset($_POST['save_record'])) {
    $user_id = $_POST['user_id'] ?: null;
    $type = $_POST['type'];
    $amount_usd = $_POST['amount_usd'];
    $amount_yer = $amount_usd * EXCHANGE_RATE;
    $desc = cleanInput($_POST['description']);
    $record_id = isset($_POST['record_id']) ? $_POST['record_id'] : null;

    if ($record_id) {
        $stmt = $pdo->prepare("UPDATE accounting SET user_id = ?, type = ?, amount_usd = ?, amount_yer = ?, description = ? WHERE id = ?");
        if($stmt->execute([$user_id, $type, $amount_usd, $amount_yer, $desc, $record_id])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تحديث السجل المحاسبي بنجاح!'];
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO accounting (user_id, type, amount_usd, amount_yer, description) VALUES (?, ?, ?, ?, ?)");
        if($stmt->execute([$user_id, $type, $amount_usd, $amount_yer, $desc])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم تسجيل العملية المالية بنجاح!'];
        }
    }
    redirect('accounting.php');
}

// Handle Delete Record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM accounting WHERE id = ?");
    if($stmt->execute([$id])) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'تم حذف السجل بنجاح!'];
    }
    redirect('accounting.php');
}

// Filters
$where_clauses = [];
$params = [];

if (!empty($_GET['user_id'])) {
    $where_clauses[] = "a.user_id = ?";
    $params[] = $_GET['user_id'];
}
if (!empty($_GET['type'])) {
    $where_clauses[] = "a.type = ?";
    $params[] = $_GET['type'];
}
if (!empty($_GET['start_date'])) {
    $where_clauses[] = "DATE(a.created_at) >= ?";
    $params[] = $_GET['start_date'];
}
if (!empty($_GET['end_date'])) {
    $where_clauses[] = "DATE(a.created_at) <= ?";
    $params[] = $_GET['end_date'];
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Summary Statistics
$today = date('Y-m-d');
$month = date('Y-m');

$stats = $pdo->query("
    SELECT 
        SUM(CASE WHEN type = 'payment' THEN amount_usd ELSE 0 END) as total_payments,
        SUM(CASE WHEN type = 'penalty' THEN amount_usd ELSE 0 END) as total_penalties,
        SUM(CASE WHEN type = 'refund' THEN amount_usd ELSE 0 END) as total_refunds,
        SUM(CASE WHEN type = 'expense' THEN amount_usd ELSE 0 END) as total_expenses,
        SUM(CASE WHEN type = 'payment' AND DATE(created_at) = '$today' THEN amount_usd ELSE 0 END) as today_revenue,
        SUM(CASE WHEN type = 'payment' AND DATE_FORMAT(created_at, '%Y-%m') = '$month' THEN amount_usd ELSE 0 END) as month_revenue
    FROM accounting
")->fetch();

$balance = $stats['total_payments'] - $stats['total_refunds'] - $stats['total_penalties'] - $stats['total_expenses'];

// Chart Data (Last 7 Days)
$chart_data = $pdo->query("
    SELECT DATE(created_at) as date, SUM(amount_usd) as daily_total 
    FROM accounting 
    WHERE type = 'payment' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetchAll();

$labels = [];
$values = [];
foreach($chart_data as $cd) {
    $labels[] = $cd['date'];
    $values[] = $cd['daily_total'];
}

// Fetch Records
$stmt = $pdo->prepare("
    SELECT a.*, u.full_name 
    FROM accounting a 
    LEFT JOIN users u ON a.user_id = u.id 
    $where_sql
    ORDER BY a.created_at DESC
");
$stmt->execute($params);
$records = $stmt->fetchAll();

$users = $pdo->query("SELECT id, full_name FROM users ORDER BY full_name ASC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none me-2" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">النظام المحاسبي المتكامل</h4>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary shadow-sm" onclick="exportToCSV()">
                <i class="fas fa-file-export me-2"></i> تصدير CSV
            </button>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addRecordModal">
                <i class="fas fa-plus-circle me-2"></i> تسجيل عملية مالية
            </button>
        </div>
    </div>

    <!-- Stats Summary Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                            <i class="fas fa-hand-holding-dollar fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted fw-bold">إيرادات اليوم</div>
                            <h3 class="fw-bold text-success mb-0"><?= number_format($stats['today_revenue'], 2) ?> $</h3>
                        </div>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted fw-bold">إيرادات الشهر</div>
                            <h3 class="fw-bold text-primary mb-0"><?= number_format($stats['month_revenue'], 2) ?> $</h3>
                        </div>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                            <i class="fas fa-money-bill-transfer fa-2x"></i>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted fw-bold">إجمالي المصروفات</div>
                            <h3 class="fw-bold text-danger mb-0"><?= number_format($stats['total_expenses'], 2) ?> $</h3>
                        </div>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-primary text-white shadow h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-4 position-relative">
                    <i class="fas fa-wallet position-absolute end-0 bottom-0 m-3 opacity-25 fa-5x" style="transform: rotate(-15deg);"></i>
                    <div class="small opacity-75 fw-bold mb-1">الرصيد الصافي</div>
                    <h2 class="fw-bold mb-1"><?= number_format($balance, 2) ?> $</h2>
                    <div class="fw-bold opacity-75">≈ <?= number_format($balance * EXCHANGE_RATE) ?> ر.ي</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">تحليل الإيرادات (آخر 7 أيام)</h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="revenueChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <!-- Filters -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">فلترة السجلات</h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">المستخدم</label>
                            <select name="user_id" class="form-select rounded-pill px-3">
                                <option value="">كل المستخدمين</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= isset($_GET['user_id']) && $_GET['user_id'] == $u['id'] ? 'selected' : '' ?>><?= $u['full_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">نوع العملية</label>
                            <select name="type" class="form-select rounded-pill px-3">
                                <option value="">الكل</option>
                                <option value="payment" <?= isset($_GET['type']) && $_GET['type'] == 'payment' ? 'selected' : '' ?>>إيراد (دفع)</option>
                                <option value="expense" <?= isset($_GET['type']) && $_GET['type'] == 'expense' ? 'selected' : '' ?>>مصروف</option>
                                <option value="penalty" <?= isset($_GET['type']) && $_GET['type'] == 'penalty' ? 'selected' : '' ?>>غرامة</option>
                                <option value="refund" <?= isset($_GET['type']) && $_GET['type'] == 'refund' ? 'selected' : '' ?>>إرجاع</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold">من تاريخ</label>
                                <input type="date" name="start_date" class="form-control rounded-pill px-3" value="<?= $_GET['start_date'] ?? '' ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">إلى تاريخ</label>
                                <input type="date" name="end_date" class="form-control rounded-pill px-3" value="<?= $_GET['end_date'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill">تطبيق الفلترة</button>
                            <a href="accounting.php" class="btn btn-light rounded-pill border">إعادة تعيين</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm border-0" style="border-radius: 20px;">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">سجل المعاملات المالية</h5>
            <span class="badge bg-light text-dark border p-2 px-3 rounded-pill"><?= count($records) ?> عملية</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center" id="accountingTable">
                    <thead class="table-light">
                        <tr>
                            <th>المستخدم</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>البيان</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $r): ?>
                            <tr>
                                <td>
                                    <?php if($r['full_name']): ?>
                                        <div class="fw-bold text-dark"><?= $r['full_name'] ?></div>
                                    <?php else: ?>
                                        <span class="text-muted">نظام / عام</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $type_labels = [
                                        'payment' => ['text' => 'إيراد', 'class' => 'success'],
                                        'expense' => ['text' => 'مصروف', 'class' => 'danger'],
                                        'penalty' => ['text' => 'غرامة', 'class' => 'warning'],
                                        'refund' => ['text' => 'إرجاع', 'class' => 'info']
                                    ];
                                    $label = $type_labels[$r['type']];
                                    ?>
                                    <span class="badge bg-<?= $label['class'] ?>-subtle text-<?= $label['class'] ?> border border-<?= $label['class'] ?> px-3 rounded-pill">
                                        <?= $label['text'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= number_format($r['amount_usd'], 2) ?> $</div>
                                    <div class="small text-muted"><?= number_format($r['amount_yer']) ?> ر.ي</div>
                                </td>
                                <td><div class="small text-muted text-truncate mx-auto" style="max-width: 250px;"><?= $r['description'] ?></div></td>
                                <td><span class="small text-muted fw-bold"><?= date('Y-m-d H:i', strtotime($r['created_at'])) ?></span></td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                        <button class="btn btn-sm btn-white border-0 edit-record-btn" data-record='<?= json_encode($r) ?>' title="تعديل">
                                            <i class="fas fa-edit text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-white border-0 delete-record-btn" data-id="<?= $r['id'] ?>" title="حذف">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($records)): ?>
                            <tr><td colspan="6" class="py-5 text-muted">لا توجد سجلات مالية مسجلة.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Record Modal -->
<div class="modal fade" id="addRecordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="recordModalTitle">تسجيل عملية مالية</h5>
                    <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="record_id" id="record_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">المستخدم (اختياري للعام)</label>
                        <select name="user_id" id="record_user" class="form-select rounded-pill px-3">
                            <option value="">-- نظام / مصروفات عامة --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= $u['full_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">نوع العملية</label>
                            <select name="type" id="record_type" class="form-select rounded-pill px-3" required>
                                <option value="payment">إيراد (Payment)</option>
                                <option value="expense">مصروف (Expense)</option>
                                <option value="penalty">غرامة (Penalty)</option>
                                <option value="refund">إرجاع (Refund)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">المبلغ ($)</label>
                            <input type="number" step="0.01" name="amount_usd" id="record_amount" class="form-control rounded-pill px-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">البيان / السبب</label>
                        <textarea name="description" id="record_desc" class="form-control rounded-4" rows="3" required placeholder="اكتب تفاصيل العملية هنا..."></textarea>
                    </div>
                    <div id="yer-hint" class="bg-light p-2 rounded-3 text-center small fw-bold text-primary"></div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="save_record" class="btn btn-primary rounded-pill px-5 shadow">حفظ السجل المالي</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Chart Initialization
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'الإيرادات اليومية ($)',
                data: <?= json_encode($values) ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });

    // Edit Logic
    $('.edit-record-btn').click(function() {
        const r = $(this).data('record');
        $('#record_id').val(r.id);
        $('#record_user').val(r.user_id);
        $('#record_type').val(r.type);
        $('#record_amount').val(r.amount_usd).trigger('input');
        $('#record_desc').val(r.description);
        $('#recordModalTitle').text('تعديل السجل المالي');
        $('#addRecordModal').modal('show');
    });

    // Delete Logic
    $('.delete-record-btn').click(function() {
        const id = $(this).data('id');
        confirmAction('حذف السجل؟', 'هل أنت متأكد من حذف هذا السجل المحاسبي؟', 'نعم، احذفه', function() {
            window.location.href = 'accounting.php?delete=' + id;
        });
    });

    // USD to YER Hint
    $('#record_amount').on('input', function() {
        const val = $(this).val();
        if(val) {
            const yer = Math.round(val * <?= EXCHANGE_RATE ?>);
            $('#yer-hint').text('القيمة بالريال اليمني: ' + yer.toLocaleString() + ' ر.ي');
        } else {
            $('#yer-hint').text('');
        }
    });

    // Reset Modal
    $('#addRecordModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $('#record_id').val('');
        $('#yer-hint').text('');
        $('#recordModalTitle').text('تسجيل عملية مالية');
    });
});

function exportToCSV() {
    let csv = [];
    let rows = document.querySelectorAll("#accountingTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length - 1; j++) {
            let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, "").replace(/,/g, ";");
            row.push(data);
        }
        csv.push(row.join(","));
    }

    let csvContent = "data:text/csv;charset=utf-8,\uFEFF" + csv.join("\n");
    let encodedUri = encodeURI(csvContent);
    let link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "accounting_report_" + new Date().toLocaleDateString() + ".csv");
    document.body.appendChild(link);
    link.click();
}
</script>
