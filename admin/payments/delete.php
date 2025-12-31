<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$paymentId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($paymentId) {
    $stmt = $pdo->prepare("DELETE FROM payments WHERE id = ?");
    $stmt->execute([$paymentId]);
}

header('Location: ' . BASE_URL . '/admin/payments/index.php');
exit;
