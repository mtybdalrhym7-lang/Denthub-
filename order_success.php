<?php
include 'includes/config.php';
$pageTitle = "تم بنجاح";

if (!isset($_SESSION['order_success'])) {
    redirect('index.php');
}

$message = $_SESSION['order_success'];
unset($_SESSION['order_success']);

include 'includes/header.php';
?>

<div class="container py-5 text-center">
    <div class="py-5">
        <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
        <h1 class="display-4 fw-bold">شكراً لك!</h1>
        <p class="lead mb-5"><?= $message ?></p>
        <div class="d-flex justify-content-center gap-3">
            <a href="orders.php" class="btn btn-primary btn-lg">تتبع طلباتي</a>
            <a href="shop.php" class="btn btn-outline-primary btn-lg">العودة للمتجر</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
