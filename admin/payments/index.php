<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Payment Records | Aayug Academy';

$payments = $pdo->query("SELECT p.id, p.amount, p.payment_mode, p.payment_date, s.name AS student_name, c.title AS course_title
    FROM payments p
    JOIN students s ON s.id = p.student_id
    JOIN courses c ON c.id = p.course_id
    ORDER BY p.payment_date DESC, p.created_at DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Payment Records</h2>
    <a href="<?php echo BASE_URL; ?>/admin/payments/create.php" class="btn btn-primary">Add Payment</a>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Amount</th>
                        <th>Mode</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($payments): ?>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo e($payment['student_name']); ?></td>
                                <td><?php echo e($payment['course_title']); ?></td>
                                <td>Rs. <?php echo e(number_format((float)$payment['amount'], 2)); ?></td>
                                <td><?php echo e($payment['payment_mode']); ?></td>
                                <td><?php echo e(date('d M Y', strtotime($payment['payment_date']))); ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/payments/edit.php?id=<?php echo (int)$payment['id']; ?>">Edit</a>
                                    <form method="post" action="<?php echo BASE_URL; ?>/admin/payments/delete.php" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo (int)$payment['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this payment record?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No payment records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
