<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("SELECT photo FROM faculty WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    $delete = $pdo->prepare("DELETE FROM faculty WHERE id = ?");
    $delete->execute([$id]);

    if ($row && strpos($row['photo'], 'uploads/faculty/') === 0) {
        $filePath = __DIR__ . '/../../' . $row['photo'];
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}

header('Location: ' . BASE_URL . '/admin/faculty/index.php');
exit;
