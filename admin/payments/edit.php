<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Edit Payment | Aayug Academy';
$message = '';
$error = '';
$paymentModes = ['Cash', 'UPI', 'Bank Transfer', 'Card'];

$paymentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$paymentId) {
    header('Location: ' . BASE_URL . '/admin/payments/index.php');
    exit;
}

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
        $stmt = $pdo->prepare("UPDATE payments SET student_id = ?, course_id = ?, amount = ?, payment_mode = ?, payment_date = ? WHERE id = ?");
        $stmt->execute([$studentId, $courseId, $amount, $paymentMode, $paymentDate, $paymentId]);
        $message = 'Payment record updated successfully.';
    }
}

$paymentStmt = $pdo->prepare("SELECT * FROM payments WHERE id = ?");
$paymentStmt->execute([$paymentId]);
$payment = $paymentStmt->fetch();
if (!$payment) {
    header('Location: ' . BASE_URL . '/admin/payments/index.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Edit Payment</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select" required>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo (int)$student['id']; ?>" <?php echo (int)$payment['student_id'] === (int)$student['id'] ? 'selected' : ''; ?>>
                                <?php echo e($student['name']); ?> (<?php echo e($student['email']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo (int)$course['id']; ?>" <?php echo (int)$payment['course_id'] === (int)$course['id'] ? 'selected' : ''; ?>>
                                <?php echo e($course['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label class="form-label">Amount (Rs.)</label>
                    <input type="number" step="0.01" min="0" name="amount" class="form-control" value="<?php echo e($payment['amount']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Mode</label>
                    <select name="payment_mode" class="form-select" required>
                        <?php foreach ($paymentModes as $mode): ?>
                            <option value="<?php echo e($mode); ?>" <?php echo $payment['payment_mode'] === $mode ? 'selected' : ''; ?>><?php echo e($mode); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" class="form-control" value="<?php echo e($payment['payment_date']); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Update Payment</button>
            <a href="<?php echo BASE_URL; ?>/admin/payments/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
