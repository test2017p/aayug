<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Add Batch | Aayug Academy';
$message = '';
$error = '';

$courses = $pdo->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();
$faculty = $pdo->query("SELECT id, name FROM faculty ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $facultyId = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT);
    $startTime = trim($_POST['start_time'] ?? '');
    $endTime = trim($_POST['end_time'] ?? '');

    if ($name === '' || !$courseId || !$facultyId || $startTime === '' || $endTime === '') {
        $error = 'Please fill all fields.';
    } elseif (strtotime($startTime) >= strtotime($endTime)) {
        $error = 'End time must be after start time.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO batches (name, course_id, faculty_id, start_time, end_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $courseId, $facultyId, $startTime, $endTime]);
        $message = 'Batch created successfully.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Add Batch</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<?php if (!$courses || !$faculty): ?>
    <div class="alert alert-warning">Please add courses and faculty before creating a batch.</div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Batch Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">Select a course</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo (int)$course['id']; ?>"><?php echo e($course['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Faculty</label>
                    <select name="faculty_id" class="form-select" required>
                        <option value="">Select faculty</option>
                        <?php foreach ($faculty as $member): ?>
                            <option value="<?php echo (int)$member['id']; ?>"><?php echo e($member['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Save Batch</button>
            <a href="<?php echo BASE_URL; ?>/admin/batches/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
