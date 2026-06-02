<?php
include 'includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الدخول أولاً!']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action == 'join') {
    $group_order_id = isset($_POST['group_order_id']) ? (int)$_POST['group_order_id'] : null;

    if (!$group_order_id) {
        echo json_encode(['status' => 'error', 'message' => 'طلب غير صالح!']);
        exit;
    }

    // Check if group order is still active
    $stmt = $pdo->prepare("SELECT * FROM group_orders WHERE id = ? AND status = 'active' AND end_date > NOW()");
    $stmt->execute([$group_order_id]);
    $group_order = $stmt->fetch();

    if (!$group_order) {
        echo json_encode(['status' => 'error', 'message' => 'هذا الطلب الجماعي لم يعد متاحاً!']);
        exit;
    }

    // Check if user already joined
    $stmt = $pdo->prepare("SELECT id FROM group_order_participants WHERE group_order_id = ? AND user_id = ?");
    $stmt->execute([$group_order_id, $user_id]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'info', 'message' => 'لقد انضممت بالفعل لهذا الطلب!']);
        exit;
    }

    // Start transaction
    try {
        $pdo->beginTransaction();

        // Add participant
        $stmt = $pdo->prepare("INSERT INTO group_order_participants (group_order_id, user_id) VALUES (?, ?)");
        $stmt->execute([$group_order_id, $user_id]);

        // Update current count
        $stmt = $pdo->prepare("UPDATE group_orders SET current_count = current_count + 1 WHERE id = ?");
        $stmt->execute([$group_order_id]);

        // Check if target reached
        $stmt = $pdo->prepare("SELECT current_count, target_count FROM group_orders WHERE id = ?");
        $stmt->execute([$group_order_id]);
        $updated_order = $stmt->fetch();

        if ($updated_order['current_count'] >= $updated_order['target_count']) {
            // Optional: Mark as completed or send notifications
            // $stmt = $pdo->prepare("UPDATE group_orders SET status = 'completed' WHERE id = ?");
            // $stmt->execute([$group_order_id]);
        }

        $pdo->commit();
        echo json_encode([
            'status' => 'success', 
            'message' => 'تم الانضمام للطلب الجماعي بنجاح!',
            'current_count' => $updated_order['current_count'],
            'target_count' => $updated_order['target_count']
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء الانضمام: ' . $e->getMessage()]);
    }
    exit;
}
?>
