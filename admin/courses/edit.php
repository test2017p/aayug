<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Edit Course | Aayug Academy';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = '';
$error = '';

if (!$id) {
    header('Location: ' . BASE_URL . '/admin/courses/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: ' . BASE_URL . '/admin/courses/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $fee = trim($_POST['fee'] ?? '');
    $level = trim($_POST['level'] ?? '');

    if ($title === '' || $description === '' || $duration === '' || $fee === '' || $level === '') {
        $error = 'Please fill all fields.';
    } else {
        $update = $pdo->prepare("UPDATE courses SET title = ?, description = ?, duration = ?, fee = ?, level = ? WHERE id = ?");
        $update->execute([$title, $description, $duration, $fee, $level, $id]);
        $message = 'Course updated successfully.';
        $stmt->execute([$id]);
        $course = $stmt->fetch();
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Edit Course</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo e($course['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo e($course['description']); ?></textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control" value="<?php echo e($course['duration']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fee (Rs.)</label>
                    <input type="number" step="0.01" name="fee" class="form-control" value="<?php echo e($course['fee']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Level</label>
                    <input type="text" name="level" class="form-control" value="<?php echo e($course['level']); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Update Course</button>
            <a href="<?php echo BASE_URL; ?>/admin/courses/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
