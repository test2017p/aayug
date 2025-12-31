<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Course Details | Aayug Academy';

$courseId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$course = null;
$error = '';
$enrollmentMessage = '';
$enrolled = false;
$studentId = is_student_logged_in() ? (int)$_SESSION['student_id'] : null;

if (!$courseId) {
    $error = 'Invalid course selection.';
} else {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    if (!$course) {
        $error = 'Course not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    if (!$studentId) {
        $enrollmentMessage = 'Please login to enroll in this course.';
    } elseif ($courseId) {
        $check = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $check->execute([$studentId, $courseId]);
        if ($check->fetchColumn()) {
            $enrolled = true;
            $enrollmentMessage = 'You are already enrolled in this course.';
        } else {
            $insert = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
            $insert->execute([$studentId, $courseId]);
            $enrolled = true;
            $enrollmentMessage = 'Enrollment successful.';
        }
    }
} elseif ($studentId && $courseId) {
    $check = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $check->execute([$studentId, $courseId]);
    $enrolled = (bool)$check->fetchColumn();
}

include __DIR__ . '/includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-warning"><?php echo e($error); ?></div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <h2 class="section-title"><?php echo e($course['title']); ?></h2>
                    <p><?php echo e($course['description']); ?></p>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($enrollmentMessage): ?>
                                <div class="alert alert-info"><?php echo e($enrollmentMessage); ?></div>
                            <?php endif; ?>
                            <p><strong>Duration:</strong> <?php echo e($course['duration']); ?></p>
                            <p><strong>Level:</strong> <?php echo e($course['level']); ?></p>
                            <p><strong>Fee:</strong> Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></p>
                            <?php if ($studentId): ?>
                                <?php if ($enrolled): ?>
                                    <span class="badge bg-success w-100 py-2">Already Enrolled</span>
                                <?php else: ?>
                                    <form method="post">
                                        <button type="submit" name="enroll" class="btn btn-primary w-100">Enroll Now</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <a class="btn btn-primary w-100" href="<?php echo BASE_URL; ?>/student-login.php">Login to Enroll</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <a class="btn btn-link mt-3" href="<?php echo BASE_URL; ?>/courses.php">Back to Courses</a>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
