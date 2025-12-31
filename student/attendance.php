<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'Attendance | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];

$summaryStmt = $pdo->prepare("SELECT COUNT(*) AS total_classes,
    SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS total_present
    FROM attendance a
    JOIN batch_students bs ON bs.batch_id = a.batch_id AND bs.student_id = a.student_id
    WHERE a.student_id = ?");
$summaryStmt->execute([$studentId]);
$summary = $summaryStmt->fetch();
$totalClasses = (int)($summary['total_classes'] ?? 0);
$totalPresent = (int)($summary['total_present'] ?? 0);
// Calculate percentage from totals for the student view.
$attendancePercent = $totalClasses > 0 ? round(($totalPresent / $totalClasses) * 100, 2) : 0;

$historyStmt = $pdo->prepare("SELECT a.attendance_date, a.status, b.name AS batch_name
    FROM attendance a
    JOIN batches b ON b.id = a.batch_id
    WHERE a.student_id = ?
    ORDER BY a.attendance_date DESC");
$historyStmt->execute([$studentId]);
$attendanceHistory = $historyStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Attendance Overview</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Total Classes</h6>
                        <h3 class="fw-bold"><?php echo $totalClasses; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Total Present</h6>
                        <h3 class="fw-bold"><?php echo $totalPresent; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Attendance %</h6>
                        <h3 class="fw-bold"><?php echo e(number_format($attendancePercent, 2)); ?>%</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="fw-bold">Attendance History</h5>
                <?php if ($attendanceHistory): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Batch</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendanceHistory as $row): ?>
                                    <tr>
                                        <td><?php echo e(date('d M Y', strtotime($row['attendance_date']))); ?></td>
                                        <td><?php echo e($row['batch_name']); ?></td>
                                        <td><?php echo e($row['status']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="mb-0">No attendance records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
