<?php
include 'includes/config.php';

// Handle AJAX requests
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'get_levels') {
        $stmt = $pdo->prepare("SELECT * FROM levels");
        $stmt->execute();
        echo json_encode($stmt->fetchAll());
        exit;
    }
    if ($_GET['action'] == 'get_subjects' && isset($_GET['university_id']) && isset($_GET['level_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM subjects WHERE university_id = ? AND level_id = ?");
        $stmt->execute([$_GET['university_id'], $_GET['level_id']]);
        echo json_encode($stmt->fetchAll());
        exit;
    }
    if ($_GET['action'] == 'get_kits' && isset($_GET['subject_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM kits WHERE subject_id = ?");
        $stmt->execute([$_GET['subject_id']]);
        echo json_encode($stmt->fetchAll());
        exit;
    }
}

// Fetch Universities for the initial dropdown
$universities = $pdo->query("SELECT * FROM universities")->fetchAll();

$pageTitle = 'حقائب الجامعات';
include 'includes/header.php';
?>

<div class="hero-section py-5 text-white mb-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3 h2">نظام الحقائب الجامعية (University Kits)</h1>
        <p class="lead opacity-75">اختر جامعتك ومستواك الدراسي للحصول على أفضل الأدوات المعتمدة</p>
    </div>
</div>

<div class="container py-2 mb-5">
    <div class="card border-0 shadow-sm p-4 mb-5" style="border-radius: 25px; margin-top: -60px;">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted mb-2 px-2"><i class="fas fa-university me-1 text-primary"></i>الجامعة</label>
                <select id="university-select" class="form-select bg-light border-0 p-3 rounded-4 shadow-none">
                    <option value="">-- اختر الجامعة --</option>
                    <?php foreach ($universities as $uni): ?>
                        <option value="<?= $uni['id'] ?>"><?= $uni['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted mb-2 px-2"><i class="fas fa-layer-group me-1 text-primary"></i>المستوى الدراسي</label>
                <select id="level-select" class="form-select bg-light border-0 p-3 rounded-4 shadow-none" disabled>
                    <option value="">-- اختر المستوى --</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted mb-2 px-2"><i class="fas fa-book me-1 text-primary"></i>المادة الدراسية</label>
                <select id="subject-select" class="form-select bg-light border-0 p-3 rounded-4 shadow-none" disabled>
                    <option value="">-- اختر المادة --</option>
                </select>
            </div>
        </div>
    </div>

    <div id="kits-container" class="row g-4">
        <div class="col-12 text-center py-5">
            <div class="opacity-25 mb-3"><i class="fas fa-box-open fa-4x"></i></div>
            <h5 class="text-muted fw-bold">يرجى اختيار الجامعة والمادة لعرض الحقائب المتاحة</h5>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#university-select').change(function() {
        const uniId = $(this).val();
        if (uniId) {
            $.get('kits.php?action=get_levels', function(data) {
                const levels = JSON.parse(data);
                let html = '<option value="">-- اختر المستوى --</option>';
                levels.forEach(l => html += `<option value="${l.id}">${l.name}</option>`);
                $('#level-select').html(html).prop('disabled', false);
                $('#subject-select').html('<option value="">-- اختر المادة --</option>').prop('disabled', true);
            });
        }
    });

    $('#level-select').change(function() {
        const levelId = $(this).val();
        const uniId = $('#university-select').val();
        if (levelId && uniId) {
            $.get(`kits.php?action=get_subjects&university_id=${uniId}&level_id=${levelId}`, function(data) {
                const subjects = JSON.parse(data);
                let html = '<option value="">-- اختر المادة --</option>';
                subjects.forEach(s => html += `<option value="${s.id}">${s.name}</option>`);
                $('#subject-select').html(html).prop('disabled', false);
            });
        }
    });

    $('#subject-select').change(function() {
        const subjectId = $(this).val();
        if (subjectId) {
            $.get(`kits.php?action=get_kits&subject_id=${subjectId}`, function(data) {
                const kits = JSON.parse(data);
                let html = '';
                if (kits.length === 0) {
                    html = `
                        <div class="col-12 text-center py-5">
                            <div class="text-muted mb-3"><i class="fas fa-search fa-3x"></i></div>
                            <h5 class="text-muted">لا توجد حقائب متاحة لهذه المادة حالياً.</h5>
                        </div>
                    `;
                } else {
                    kits.forEach(k => {
                        html += `
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="fw-bold text-dark mb-0">${k.name}</h5>
                                            ${k.is_approved_by_students ? '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small fw-bold"><i class="fas fa-check-circle"></i> معتمد</span>' : ''}
                                        </div>
                                        <p class="text-muted small mb-4 lh-lg">${k.description}</p>
                                        <div class="bg-light p-3 rounded-4 mb-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted fw-bold">سعر الباقة:</span>
                                                <span class="fw-bold text-primary h5 mb-0">${k.price_package} $</span>
                                            </div>
                                        </div>
                                        <a href="kit_details.php?id=${k.id}" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                                            عرض التفاصيل <i class="fas fa-chevron-left ms-1 small"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                }
                $('#kits-container').hide().html(html).fadeIn();
            });
        }
    });
});
</script>
