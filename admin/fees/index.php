<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Fees Setup | Aayug Academy';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $fee = trim($_POST['fee'] ?? '');
    if (!$courseId || $fee === '' || !is_numeric($fee) || (float)$fee < 0) {
        $error = 'Please enter a valid fee amount.';
    } else {
        $stmt = $pdo->prepare("UPDATE courses SET fee = ? WHERE id = ?");
        $stmt->execute([$fee, $courseId]);
        $message = 'Course fee updated successfully.';
    }
}

$courses = $pdo->query("SELECT id, title, fee FROM courses ORDER BY title")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Fees Setup</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Total Fees (Rs.)</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($courses): ?>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo e($course['title']); ?></td>
                                <td>Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></td>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <input type="hidden" name="course_id" value="<?php echo (int)$course['id']; ?>">
                                        <input type="number" step="0.01" min="0" name="fee" class="form-control form-control-sm" value="<?php echo e($course['fee']); ?>" required>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No courses found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
