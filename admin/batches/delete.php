<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$batchId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($batchId) {
    $stmt = $pdo->prepare("DELETE FROM batches WHERE id = ?");
    $stmt->execute([$batchId]);
}

header('Location: ' . BASE_URL . '/admin/batches/index.php');
exit;
