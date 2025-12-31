<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Edit Announcement | Aayug Academy';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = '';
$error = '';

if (!$id) {
    header('Location: ' . BASE_URL . '/admin/announcements/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
$stmt->execute([$id]);
$announcement = $stmt->fetch();

if (!$announcement) {
    header('Location: ' . BASE_URL . '/admin/announcements/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $messageBody = trim($_POST['message'] ?? '');

    if ($title === '' || $messageBody === '') {
        $error = 'Please fill all fields.';
    } else {
        $update = $pdo->prepare("UPDATE announcements SET title = ?, message = ? WHERE id = ?");
        $update->execute([$title, $messageBody, $id]);
        $message = 'Announcement updated successfully.';
        $stmt->execute([$id]);
        $announcement = $stmt->fetch();
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Edit Announcement</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo e($announcement['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required><?php echo e($announcement['message']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo BASE_URL; ?>/admin/announcements/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
