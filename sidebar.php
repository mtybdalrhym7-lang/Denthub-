<div class="sidebar d-flex flex-column p-3" id="adminSidebar">
    <div class="d-flex align-items-center mb-4 px-2 border-bottom pb-3">
        <img src="../assets/img/logo.png" alt="Logo" height="45" class="me-2" style="filter: brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
        <h4 class="mb-0 fw-bold" style="font-size: 1.25rem; letter-spacing: -0.5px;">Dentl <span class="text-info">Hub</span> Admin</h4>
    </div>
    
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-line me-2"></i> الرئيسية
            </a>
        </li>
        <li>
            <a href="products.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
                <i class="fas fa-box me-2"></i> المنتجات
            </a>
        </li>
        <li>
            <a href="categories.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : '' ?>">
                <i class="fas fa-tags me-2"></i> التصنيفات
            </a>
        </li>
        <li>
            <a href="universities.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'universities.php' ? 'active' : '' ?>">
                <i class="fas fa-university me-2"></i> الجامعات والـ Kits
            </a>
        </li>
        <li>
            <a href="orders.php" class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['orders.php', 'order_details.php']) ? 'active' : '' ?>">
                <i class="fas fa-shopping-basket me-2"></i> الطلبات
            </a>
        </li>
        <li>
            <a href="users.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                <i class="fas fa-users me-2"></i> المستخدمين
            </a>
        </li>
        <li>
            <a href="clinics.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'clinics.php' ? 'active' : '' ?>">
                <i class="fas fa-clinic-medical me-2"></i> العيادات
            </a>
        </li>
        <li>
            <a href="subscriptions.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'subscriptions.php' ? 'active' : '' ?>">
                <i class="fas fa-file-invoice-dollar me-2"></i> الاشتراكات
            </a>
        </li>
        <li>
            <a href="group_orders.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'group_orders.php' ? 'active' : '' ?>">
                <i class="fas fa-layer-group me-2"></i> الطلبات الجماعية
            </a>
        </li>
        <li>
            <a href="accounting.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'accounting.php' ? 'active' : '' ?>">
                <i class="fas fa-wallet me-2"></i> المحاسبة
            </a>
        </li>
        <li>
            <a href="ads.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'ads.php' ? 'active' : '' ?>">
                <i class="fas fa-ad me-2"></i> الإعلانات
            </a>
        </li>
        <li>
            <a href="messages.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : '' ?>">
                <i class="fas fa-envelope me-2"></i> الرسائل
            </a>
        </li>
    </ul>

    <hr class="text-secondary">
    
    <div class="dropdown mt-4 pb-4">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-2" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-primary rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="fas fa-user-shield"></i>
            </div>
            <strong>المسؤول</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../index.php"><i class="fas fa-eye me-2"></i> عرض الموقع</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج</a></li>
        </ul>
    </div>
</div>
