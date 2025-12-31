<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$entryId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($entryId) {
    $stmt = $pdo->prepare("DELETE FROM timetables WHERE id = ?");
    $stmt->execute([$entryId]);
}

header('Location: ' . BASE_URL . '/admin/timetables/index.php');
exit;
