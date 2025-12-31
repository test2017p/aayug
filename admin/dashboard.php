<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pageTitle = 'Admin Dashboard | Aayug Academy';

$studentCount = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$courseCount = (int)$pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$enquiryCount = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$newStudentCount = (int)$pdo->query("SELECT COUNT(*) FROM students WHERE created_at >= CURDATE()")->fetchColumn();

$recentEnquiriesStmt = $pdo->query("SELECT name, subject, created_at, replied_at FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recentEnquiries = $recentEnquiriesStmt->fetchAll();

$popularCourseStmt = $pdo->query("SELECT c.title, COUNT(e.id) AS total
    FROM courses c
    LEFT JOIN enrollments e ON e.course_id = c.id
    GROUP BY c.id
    ORDER BY total DESC, c.title ASC
    LIMIT 1");
$popularCourse = $popularCourseStmt->fetch();
$popularCourseTitle = $popularCourse ? $popularCourse['title'] : 'No enrollments yet';
$popularCourseCount = $popularCourse ? (int)$popularCourse['total'] : 0;

include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Dashboard Overview</h2>
<div class="row g-4">
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6 class="text-uppercase">Total Students</h6>
                <h3 class="fw-bold"><?php echo $studentCount; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6 class="text-uppercase">Total Courses</h6>
                <h3 class="fw-bold"><?php echo $courseCount; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6 class="text-uppercase">Total Enquiries</h6>
                <h3 class="fw-bold"><?php echo $enquiryCount; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6 class="text-uppercase">New Students Today</h6>
                <h3 class="fw-bold"><?php echo $newStudentCount; ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="fw-bold">Most Enrolled Course</h5>
                <p class="mb-1"><?php echo e($popularCourseTitle); ?></p>
                <small class="text-muted">Total enrollments: <?php echo $popularCourseCount; ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="fw-bold">Recent Enquiries</h5>
                <?php if ($recentEnquiries): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentEnquiries as $enquiry): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div><?php echo e($enquiry['name']); ?> - <?php echo e($enquiry['subject']); ?></div>
                                    <small class="text-muted"><?php echo e(date('d M Y', strtotime($enquiry['created_at']))); ?></small>
                                </div>
                                <?php if ($enquiry['replied_at']): ?>
                                    <span class="badge bg-success">Replied</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">No recent enquiries.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="fw-bold">Institute Snapshot</h5>
        <canvas id="statsChart" height="120"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statsChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Students', 'Courses', 'Enquiries'],
        datasets: [{
            label: 'Count',
            data: [<?php echo $studentCount; ?>, <?php echo $courseCount; ?>, <?php echo $enquiryCount; ?>],
            backgroundColor: ['#f6ae2d', '#2f77bf', '#3aaed8']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
