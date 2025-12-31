<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Add Payment | Aayug Academy';
$message = '';
$error = '';
$paymentModes = ['Cash', 'UPI', 'Bank Transfer', 'Card'];

$students = $pdo->query("SELECT id, name, email FROM students ORDER BY name")->fetchAll();
$courses = $pdo->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
    $courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $amount = trim($_POST['amount'] ?? '');
    $paymentMode = trim($_POST['payment_mode'] ?? '');
    $paymentDate = trim($_POST['payment_date'] ?? '');

    $dateValid = DateTime::createFromFormat('Y-m-d', $paymentDate) !== false;
    $modeValid = in_array($paymentMode, $paymentModes, true);
    if (!$studentId || !$courseId || $amount === '' || !is_numeric($amount) || (float)$amount <= 0 || !$modeValid || !$dateValid) {
        $error = 'Please provide valid payment details.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO payments (student_id, course_id, amount, payment_mode, payment_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$studentId, $courseId, $amount, $paymentMode, $paymentDate]);
        // Notify the student about the payment entry.
        $courseStmt = $pdo->prepare("SELECT title FROM courses WHERE id = ?");
        $courseStmt->execute([$courseId]);
        $courseTitle = $courseStmt->fetchColumn() ?: 'your course';
        $notify = $pdo->prepare("INSERT INTO notifications (student_id, title, message) VALUES (?, ?, ?)");
        $notifyTitle = 'Payment Recorded';
        $notifyMessage = 'Payment of Rs. ' . number_format((float)$amount, 2) . ' recorded for ' . $courseTitle . '.';
        $notify->execute([$studentId, $notifyTitle, $notifyMessage]);
        $message = 'Payment record added successfully.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Add Payment</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<?php if (!$students || !$courses): ?>
    <div class="alert alert-warning">Please add students and courses before recording payments.</div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo (int)$student['id']; ?>"><?php echo e($student['name']); ?> (<?php echo e($student['email']); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">Select course</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo (int)$course['id']; ?>"><?php echo e($course['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label class="form-label">Amount (Rs.)</label>
                    <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Mode</label>
                    <select name="payment_mode" class="form-select" required>
                        <option value="">Select mode</option>
                        <?php foreach ($paymentModes as $mode): ?>
                            <option value="<?php echo e($mode); ?>"><?php echo e($mode); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Save Payment</button>
            <a href="<?php echo BASE_URL; ?>/admin/payments/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
