<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'Fees Details | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];

$feesStmt = $pdo->prepare("SELECT COALESCE(SUM(c.fee), 0) FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ?");
$feesStmt->execute([$studentId]);
$totalFees = (float)$feesStmt->fetchColumn();

$paidStmt = $pdo->prepare("SELECT COALESCE(SUM(p.amount), 0) FROM payments p
    JOIN enrollments e ON e.course_id = p.course_id AND e.student_id = p.student_id
    WHERE p.student_id = ?");
$paidStmt->execute([$studentId]);
$totalPaid = (float)$paidStmt->fetchColumn();

// Derive fee status based on totals.
$pendingAmount = max(0, $totalFees - $totalPaid);
$feeStatus = 'Pending';
$feeBadgeClass = 'bg-secondary';
if ($totalFees > 0 && $totalPaid >= $totalFees) {
    $feeStatus = 'Paid';
    $feeBadgeClass = 'bg-success';
} elseif ($totalPaid > 0) {
    $feeStatus = 'Partial';
    $feeBadgeClass = 'bg-warning text-dark';
}

$paymentsStmt = $pdo->prepare("SELECT p.amount, p.payment_mode, p.payment_date, c.title AS course_title
    FROM payments p
    JOIN courses c ON c.id = p.course_id
    WHERE p.student_id = ?
    ORDER BY p.payment_date DESC, p.created_at DESC");
$paymentsStmt->execute([$studentId]);
$payments = $paymentsStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Fees Summary</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Total Fees</h6>
                        <h3 class="fw-bold">Rs. <?php echo e(number_format($totalFees, 2)); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Total Paid</h6>
                        <h3 class="fw-bold">Rs. <?php echo e(number_format($totalPaid, 2)); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Pending Amount</h6>
                        <h3 class="fw-bold">Rs. <?php echo e(number_format($pendingAmount, 2)); ?></h3>
                        <span class="badge <?php echo $feeBadgeClass; ?>"><?php echo e($feeStatus); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="fw-bold">Payment History</h5>
                <?php if ($payments): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Amount</th>
                                    <th>Mode</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?php echo e($payment['course_title']); ?></td>
                                        <td>Rs. <?php echo e(number_format((float)$payment['amount'], 2)); ?></td>
                                        <td><?php echo e($payment['payment_mode']); ?></td>
                                        <td><?php echo e(date('d M Y', strtotime($payment['payment_date']))); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="mb-0">No payments recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
