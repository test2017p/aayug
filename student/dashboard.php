<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'Student Dashboard | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];
$studentName = $_SESSION['student_name'] ?? 'Student';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE student_id = ?");
$countStmt->execute([$studentId]);
$enrolledCount = (int)$countStmt->fetchColumn();

$feesStmt = $pdo->prepare("SELECT COALESCE(SUM(c.fee), 0) FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ?");
$feesStmt->execute([$studentId]);
$totalFees = (float)$feesStmt->fetchColumn();

$paidStmt = $pdo->prepare("SELECT COALESCE(SUM(p.amount), 0) FROM payments p
    JOIN enrollments e ON e.course_id = p.course_id AND e.student_id = p.student_id
    WHERE p.student_id = ?");
$paidStmt->execute([$studentId]);
$totalPaid = (float)$paidStmt->fetchColumn();

// Use totals to show the fee status badge on the dashboard.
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

$courseStmt = $pdo->prepare("SELECT c.title, c.duration, e.enrolled_at FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ? ORDER BY e.enrolled_at DESC");
$courseStmt->execute([$studentId]);
$enrolledCourses = $courseStmt->fetchAll();

$announcementStmt = $pdo->query("SELECT title, message, created_at FROM announcements ORDER BY created_at DESC LIMIT 3");
$announcements = $announcementStmt->fetchAll();

$batchStmt = $pdo->prepare("SELECT b.name, b.start_time, b.end_time, c.title AS course_title, f.name AS faculty_name
    FROM batches b
    JOIN batch_students bs ON bs.batch_id = b.id
    JOIN courses c ON c.id = b.course_id
    JOIN faculty f ON f.id = b.faculty_id
    WHERE bs.student_id = ?
    ORDER BY b.name");
$batchStmt->execute([$studentId]);
$batches = $batchStmt->fetchAll();

$attendanceSummaryStmt = $pdo->prepare("SELECT COUNT(*) AS total_classes,
    SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS total_present
    FROM attendance a
    JOIN batch_students bs ON bs.batch_id = a.batch_id AND bs.student_id = a.student_id
    WHERE a.student_id = ?");
$attendanceSummaryStmt->execute([$studentId]);
$attendanceSummary = $attendanceSummaryStmt->fetch();
$totalClasses = (int)($attendanceSummary['total_classes'] ?? 0);
$totalPresent = (int)($attendanceSummary['total_present'] ?? 0);
$attendancePercent = $totalClasses > 0 ? round(($totalPresent / $totalClasses) * 100, 2) : 0;

$materialStmt = $pdo->prepare("SELECT sm.title, sm.file_path, sm.created_at, c.title AS course_title
    FROM study_materials sm
    JOIN enrollments e ON e.course_id = sm.course_id
    JOIN courses c ON c.id = sm.course_id
    WHERE e.student_id = ?
    ORDER BY sm.created_at DESC
    LIMIT 5");
$materialStmt->execute([$studentId]);
$materials = $materialStmt->fetchAll();

$newMaterialStmt = $pdo->prepare("SELECT COUNT(*) FROM study_materials sm
    JOIN enrollments e ON e.course_id = sm.course_id
    WHERE e.student_id = ? AND sm.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$newMaterialStmt->execute([$studentId]);
$newMaterialCount = (int)$newMaterialStmt->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Welcome, <?php echo e($studentName); ?></h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Enrolled Courses</h6>
                        <h3 class="fw-bold"><?php echo $enrolledCount; ?></h3>
                        <a href="<?php echo BASE_URL; ?>/student/courses.php" class="btn btn-sm btn-outline-primary">View Courses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase">Fees Status</h6>
                        <h3 class="fw-bold">Rs. <?php echo e(number_format($pendingAmount, 2)); ?></h3>
                        <span class="badge <?php echo $feeBadgeClass; ?>"><?php echo e($feeStatus); ?></span>
                        <div class="mt-2">
                            <a href="<?php echo BASE_URL; ?>/student/fees.php" class="btn btn-sm btn-outline-primary">View Fees</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-12">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Your Courses</h5>
                        <?php if ($enrolledCourses): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($enrolledCourses as $course): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><?php echo e($course['title']); ?></div>
                                            <small class="text-muted">Enrolled on <?php echo e(date('d M Y', strtotime($course['enrolled_at']))); ?></small>
                                        </div>
                                        <span class="badge bg-success">Enrolled</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="mb-0">You are not enrolled in any courses yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <h5 class="fw-bold mb-0">Assigned Batches</h5>
                            <div class="d-flex gap-2">
                                <a href="<?php echo BASE_URL; ?>/student/attendance.php" class="btn btn-sm btn-outline-primary">Attendance</a>
                                <a href="<?php echo BASE_URL; ?>/student/timetable.php" class="btn btn-sm btn-outline-primary">Timetable</a>
                            </div>
                        </div>
                        <?php if ($batches): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($batches as $batch): ?>
                                    <li class="list-group-item">
                                        <div class="fw-bold"><?php echo e($batch['name']); ?></div>
                                        <small class="text-muted">
                                            <?php echo e($batch['course_title']); ?> • <?php echo e($batch['faculty_name']); ?> •
                                            <?php echo e(date('g:i A', strtotime($batch['start_time']))); ?> - <?php echo e(date('g:i A', strtotime($batch['end_time']))); ?>
                                        </small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="mb-0">No batches assigned yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <h5 class="fw-bold mb-0">Attendance Summary</h5>
                            <a href="<?php echo BASE_URL; ?>/student/attendance.php" class="btn btn-sm btn-outline-primary">View Details</a>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="highlight">
                                    <div class="text-muted">Total Classes</div>
                                    <div class="fw-bold"><?php echo $totalClasses; ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="highlight">
                                    <div class="text-muted">Total Present</div>
                                    <div class="fw-bold"><?php echo $totalPresent; ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="highlight">
                                    <div class="text-muted">Attendance %</div>
                                    <div class="fw-bold"><?php echo e(number_format($attendancePercent, 2)); ?>%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">New Study Materials</h5>
                        <p class="text-muted mb-3">New in the last 7 days: <?php echo $newMaterialCount; ?></p>
                        <?php if ($materials): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($materials as $material): ?>
                                    <?php $isNew = strtotime($material['created_at']) >= strtotime('-7 days'); ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <div><?php echo e($material['title']); ?></div>
                                            <small class="text-muted"><?php echo e($material['course_title']); ?></small>
                                        </div>
                                        <?php if ($isNew): ?>
                                            <span class="badge bg-warning text-dark">New</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="mb-0">No study materials available for your courses yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Latest Announcements</h5>
                        <?php if ($announcements): ?>
                            <?php foreach ($announcements as $announcement): ?>
                                <div class="mb-3">
                                    <h6 class="mb-1"><?php echo e($announcement['title']); ?></h6>
                                    <p class="mb-1"><?php echo e($announcement['message']); ?></p>
                                    <small class="text-muted">Posted on <?php echo e(date('d M Y', strtotime($announcement['created_at']))); ?></small>
                                </div>
                                <hr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="mb-0">No announcements at the moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
