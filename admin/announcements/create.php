<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Add Announcement | Aayug Academy';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $messageBody = trim($_POST['message'] ?? '');

    if ($title === '' || $messageBody === '') {
        $error = 'Please fill all fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
        $stmt->execute([$title, $messageBody]);
        // Notify all students about the new announcement.
        $studentIds = $pdo->query("SELECT id FROM students")->fetchAll(PDO::FETCH_COLUMN);
        if ($studentIds) {
            $notify = $pdo->prepare("INSERT INTO notifications (student_id, title, message) VALUES (?, ?, ?)");
            foreach ($studentIds as $studentId) {
                $notify->execute([(int)$studentId, 'New Announcement: ' . $title, $messageBody]);
            }
        }
        $message = 'Announcement posted successfully.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Add Announcement</h2>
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
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publish</button>
            <a href="<?php echo BASE_URL; ?>/admin/announcements/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
