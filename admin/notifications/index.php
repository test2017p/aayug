<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Send Notifications | Aayug Academy';
$message = '';
$error = '';

$batches = $pdo->query("SELECT id, name FROM batches ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['message'] ?? '');
    $target = $_POST['target'] ?? 'all';
    $batchId = filter_input(INPUT_POST, 'batch_id', FILTER_VALIDATE_INT);

    if ($title === '' || $body === '') {
        $error = 'Please fill all fields.';
    } elseif ($target === 'batch' && !$batchId) {
        $error = 'Please select a batch.';
    } else {
        if ($target === 'batch') {
            $studentStmt = $pdo->prepare("SELECT DISTINCT student_id FROM batch_students WHERE batch_id = ?");
            $studentStmt->execute([$batchId]);
            $studentIds = $studentStmt->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $studentIds = $pdo->query("SELECT id FROM students")->fetchAll(PDO::FETCH_COLUMN);
        }

        if (!$studentIds) {
            $error = 'No students found for the selected target.';
        } else {
            // Insert notifications in a single transaction.
            $pdo->beginTransaction();
            try {
                $insert = $pdo->prepare("INSERT INTO notifications (student_id, title, message) VALUES (?, ?, ?)");
                foreach ($studentIds as $studentId) {
                    $insert->execute([(int)$studentId, $title, $body]);
                }
                $pdo->commit();
                $message = 'Notification sent successfully.';
            } catch (PDOException $ex) {
                $pdo->rollBack();
                $error = 'Failed to send notifications.';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Send Notifications</h2>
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
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Send To</label>
                    <select name="target" class="form-select" required>
                        <option value="all">All Students</option>
                        <option value="batch">Batch-wise Students</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Batch (optional)</label>
                    <select name="batch_id" class="form-select">
                        <option value="">Select batch</option>
                        <?php foreach ($batches as $batch): ?>
                            <option value="<?php echo (int)$batch['id']; ?>"><?php echo e($batch['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Select a batch only when sending batch-wise.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Send Notification</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
