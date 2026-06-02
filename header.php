<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- عنوان الصفحة المتغير بناءً على الصفحة الحالية -->
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?><?= SITE_NAME ?></title>
    
    <!-- استيراد الخطوط (Fonts) - خط Cairo يدعم اللغة العربية بشكل جميل -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- استيراد مكتبة Bootstrap RTL لدعم التصميم المتجاوب من اليمين لليسار -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    
    <!-- استيراد مكتبة Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- استيراد ملف التنسيقات المخصص للمنصة -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* تنسيقات خاصة بالهيدر فقط - Header Specific Overrides */
        .main-header {
            background: #fff;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        /* تصميم شريط البحث المخصص */
        .search-bar {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 5px 15px;
            border: 1px solid #eee;
            transition: all 0.3s;
        }
        .search-bar:focus-within {
            background: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }
        .search-bar input {
            background: transparent;
            border: none;
            padding: 8px 10px;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
        }
        .search-btn {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 600;
        }

        /* حاوية الروابط الرئيسية */
        .nav-container {
            background: #fff;
            padding: 10px 0;
        }
        .nav-link {
            font-weight: 600;
            color: #666 !important;
            padding: 8px 15px !important;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }
        
        /* أيقونة سلة التسوق */
        .cart-icon-btn {
            position: relative;
            background: #f8f9fa;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--primary-color);
            transition: all 0.3s;
        }
        .cart-icon-btn:hover {
            background: var(--primary-color);
            color: #fff;
        }
        /* دائرة عدد المنتجات في السلة */
        .cart-badge {
            position: absolute;
            top: -5px;
            left: -5px;
            background: var(--primary-color);
            color: #fff;
            font-size: 0.7rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        /* زر المستخدم المسجل */
        .user-btn {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 1px solid #eee;
        }
        .user-btn:hover {
            background: #eee;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="container">
        <div class="row align-items-center g-3">
            <!-- الشعار (Logo) -->
            <div class="col-lg-3 col-6 text-start">
                <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="index.php">
                    <img src="assets/img/logo.png" alt="<?= SITE_NAME ?> Logo" height="50" class="me-2" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                    <span style="font-size: 1.6rem; letter-spacing: -1px; font-weight: 800;">Dentl <span class="text-dark">Hub</span></span>
                </a>
            </div>

            <!-- شريط البحث (Search Bar) - يختفي في الشاشات الصغيرة -->
            <div class="col-lg-5 d-none d-lg-block">
                <form action="shop.php" method="GET" class="search-bar d-flex align-items-center">
                    <input type="text" name="search" placeholder="ابحث عن منتجاتك، حقائبك، موادك...">
                    <button type="submit" class="search-btn"><i class="fas fa-search me-1"></i> بحث</button>
                </form>
            </div>

            <!-- أزرار التحكم بالمستخدم والسلة (User Actions) -->
            <div class="col-lg-4 col-6 text-end d-flex align-items-center justify-content-end gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- في حال كان المستخدم مسجلاً للدخول -->
                    <div class="dropdown">
                        <a href="#" class="user-btn dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle fa-lg text-primary"></i>
                            <span class="d-none d-sm-inline"><?= explode(' ', $_SESSION['user_name'])[0] ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3 rounded-4 p-2">
                            <li><a class="dropdown-item rounded-3 py-2 text-end" href="profile.php"><i class="fas fa-id-card ms-2"></i> الملف الشخصي</a></li>
                            <li><a class="dropdown-item rounded-3 py-2 text-end" href="orders.php"><i class="fas fa-history ms-2"></i> طلباتي</a></li>
                            <?php if ($_SESSION['user_role'] == 'admin'): ?>
                                <!-- رابط لوحة التحكم للمسؤولين فقط -->
                                <li><a class="dropdown-item rounded-3 py-2 text-end text-primary fw-bold" href="admin/index.php"><i class="fas fa-shield-alt ms-2"></i> لوحة التحكم</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item rounded-3 py-2 text-end text-danger" href="logout.php"><i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- في حال لم يتم تسجيل الدخول -->
                    <a href="login.php" class="user-btn">
                        <i class="fas fa-sign-in-alt text-primary"></i>
                        <span>تسجيل الدخول</span>
                    </a>
                <?php endif; ?>

                <!-- زر سلة التسوق -->
                <a href="cart.php" class="cart-icon-btn">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span id="cart-badge" class="cart-badge">0</span>
                </a>
                
                <!-- زر القائمة للجوال -->
                <button class="btn d-lg-none border-0 shadow-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <i class="fas fa-bars fa-2x text-primary"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- شريط التنقل (Navigation Bar) -->
<nav class="nav-container sticky-top shadow-sm">
    <div class="container">
        <div class="collapse navbar-collapse d-lg-block" id="navbarNav">
            <ul class="navbar-nav d-flex flex-row flex-wrap justify-content-center justify-content-lg-start">
                <!-- روابط الصفحات مع تحديد الحالة النشطة (Active) تلقائياً -->
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : '' ?>" href="shop.php">المتجر</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kits.php' ? 'active' : '' ?>" href="kits.php">الجامعية Kits</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'group_orders.php' ? 'active' : '' ?>" href="group_orders.php">الطلب الجماعي</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'clinics.php' ? 'active' : '' ?>" href="clinics.php">اشتراكات العيادات</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'offers.php' ? 'active' : '' ?>" href="offers.php">العروض</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>" href="contact.php">اتصل بنا</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>" href="orders.php">تتبع الطلب</a></li>
            </ul>
        </div>
    </div>
</nav>
