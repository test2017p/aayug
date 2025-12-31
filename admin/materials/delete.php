<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("SELECT file_path FROM study_materials WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    $delete = $pdo->prepare("DELETE FROM study_materials WHERE id = ?");
    $delete->execute([$id]);

    if ($row) {
        $filePath = __DIR__ . '/../../' . $row['file_path'];
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}

header('Location: ' . BASE_URL . '/admin/materials/index.php');
exit;
