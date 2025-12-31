<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'My Courses | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    $courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    if ($courseId) {
        $check = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $check->execute([$studentId, $courseId]);
        if (!$check->fetch()) {
            $insert = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
            $insert->execute([$studentId, $courseId]);
            $message = 'Enrollment successful.';
        } else {
            $message = 'You are already enrolled in this course.';
        }
    }
}

$courses = $pdo->query("SELECT id, title, description, duration, fee, level FROM courses ORDER BY title")->fetchAll();
$enrolledStmt = $pdo->prepare("SELECT course_id FROM enrollments WHERE student_id = ?");
$enrolledStmt->execute([$studentId]);
$enrolledIds = $enrolledStmt->fetchAll(PDO::FETCH_COLUMN);
$enrolledLookup = array_flip($enrolledIds);

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">My Courses</h2>
        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo e($message); ?></div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge badge-level mb-2"><?php echo e($course['level']); ?></span>
                            <h5 class="card-title"><?php echo e($course['title']); ?></h5>
                            <p class="card-text"><?php echo e(substr($course['description'], 0, 120)); ?>...</p>
                            <p class="mb-2"><strong>Duration:</strong> <?php echo e($course['duration']); ?></p>
                            <p><strong>Fee:</strong> Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></p>
                            <div class="d-flex gap-2">
                                <a class="btn btn-outline-primary btn-sm" href="<?php echo BASE_URL; ?>/course-details.php?id=<?php echo (int)$course['id']; ?>">Details</a>
                                <?php if (isset($enrolledLookup[$course['id']])): ?>
                                    <span class="badge bg-success align-self-center">Enrolled</span>
                                <?php else: ?>
                                    <form method="post">
                                        <input type="hidden" name="course_id" value="<?php echo (int)$course['id']; ?>">
                                        <button type="submit" name="enroll" class="btn btn-primary btn-sm">Enroll</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
