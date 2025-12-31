<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'Study Materials | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];

$stmt = $pdo->prepare("SELECT sm.title, sm.file_path, c.title AS course_title, sm.created_at
    FROM study_materials sm
    JOIN enrollments e ON e.course_id = sm.course_id
    JOIN courses c ON c.id = sm.course_id
    WHERE e.student_id = ?
    ORDER BY sm.created_at DESC");
$stmt->execute([$studentId]);
$materials = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Study Materials</h2>
        <div class="card">
            <div class="card-body">
                <?php if ($materials): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Material</th>
                                    <th>Course</th>
                                    <th>Uploaded</th>
                                    <th>Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($materials as $material): ?>
                                    <tr>
                                        <td><?php echo e($material['title']); ?></td>
                                        <td><?php echo e($material['course_title']); ?></td>
                                        <td><?php echo e(date('d M Y', strtotime($material['created_at']))); ?></td>
                                        <td><a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL . '/' . e($material['file_path']); ?>" download>Download PDF</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="mb-0">No study materials available for your courses yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
