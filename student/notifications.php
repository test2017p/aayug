<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'Notifications | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];

$readId = filter_input(INPUT_GET, 'read', FILTER_VALIDATE_INT);
if ($readId) {
    $update = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND student_id = ?");
    $update->execute([$readId, $studentId]);
    header('Location: ' . BASE_URL . '/student/notifications.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, title, message, is_read, created_at FROM notifications WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$studentId]);
$notifications = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Notifications</h2>
        <div class="card">
            <div class="card-body">
                <?php if ($notifications): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($notifications as $notification): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="me-3">
                                    <div class="fw-bold"><?php echo e($notification['title']); ?></div>
                                    <p class="mb-1"><?php echo e($notification['message']); ?></p>
                                    <small class="text-muted"><?php echo e(date('d M Y, g:i A', strtotime($notification['created_at']))); ?></small>
                                </div>
                                <div class="text-end">
                                    <?php if ((int)$notification['is_read'] === 0): ?>
                                        <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/student/notifications.php?read=<?php echo (int)$notification['id']; ?>">Mark as read</a>
                                    <?php else: ?>
                                        <span class="badge bg-success">Read</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">No notifications yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
