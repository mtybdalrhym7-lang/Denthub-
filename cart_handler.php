<?php
include 'includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الدخول أولاً!']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action == 'add') {
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : null;
    $kit_id = isset($_POST['kit_id']) ? $_POST['kit_id'] : null;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Check if already in cart
    if ($product_id) {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND kit_id = ?");
        $stmt->execute([$user_id, $kit_id]);
    }
    
    $item = $stmt->fetch();

    if ($item) {
        $new_qty = $item['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$new_qty, $item['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, kit_id, quantity) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $product_id, $kit_id, $quantity]);
    }

    // Get total items in cart
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_items = $stmt->fetchColumn();

    echo json_encode(['status' => 'success', 'message' => 'تمت الإضافة للسلة!', 'total_items' => $total_items]);
    exit;
}

if ($action == 'get_count') {
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_items = $stmt->fetchColumn() ?: 0;
    echo json_encode(['count' => $total_items]);
    exit;
}

if ($action == 'remove') {
    $cart_id = $_POST['cart_id'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    echo json_encode(['status' => 'success']);
    exit;
}

if ($action == 'update_qty') {
    $cart_id = $_POST['cart_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $user_id]);
    }
    echo json_encode(['status' => 'success']);
    exit;
}
?>
