<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Edit Batch | Aayug Academy';
$message = '';
$error = '';

$batchId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$batchId) {
    header('Location: ' . BASE_URL . '/admin/batches/index.php');
    exit;
}

$courses = $pdo->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();
$faculty = $pdo->query("SELECT id, name FROM faculty ORDER BY name")->fetchAll();
$students = $pdo->query("SELECT id, name, email FROM students ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_batch'])) {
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
            $stmt = $pdo->prepare("UPDATE batches SET name = ?, course_id = ?, faculty_id = ?, start_time = ?, end_time = ? WHERE id = ?");
            $stmt->execute([$name, $courseId, $facultyId, $startTime, $endTime, $batchId]);
            $message = 'Batch updated successfully.';
        }
    } elseif (isset($_POST['update_students'])) {
        $selected = $_POST['students'] ?? [];
        $studentIds = [];
        foreach ($selected as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT);
            if ($id) {
                $studentIds[] = $id;
            }
        }

        // Replace assigned students in one transaction.
        $pdo->beginTransaction();
        try {
            $delete = $pdo->prepare("DELETE FROM batch_students WHERE batch_id = ?");
            $delete->execute([$batchId]);
            if ($studentIds) {
                $insert = $pdo->prepare("INSERT INTO batch_students (batch_id, student_id) VALUES (?, ?)");
                foreach ($studentIds as $studentId) {
                    $insert->execute([$batchId, $studentId]);
                }
            }
            $pdo->commit();
            $message = 'Batch students updated successfully.';
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $error = 'Failed to update students.';
        }
    }
}

$batchStmt = $pdo->prepare("SELECT * FROM batches WHERE id = ?");
$batchStmt->execute([$batchId]);
$batch = $batchStmt->fetch();
if (!$batch) {
    header('Location: ' . BASE_URL . '/admin/batches/index.php');
    exit;
}

$assignedStmt = $pdo->prepare("SELECT student_id FROM batch_students WHERE batch_id = ?");
$assignedStmt->execute([$batchId]);
$assignedIds = $assignedStmt->fetchAll(PDO::FETCH_COLUMN);
$assignedLookup = array_flip($assignedIds);

$startTimeValue = $batch['start_time'] ? date('H:i', strtotime($batch['start_time'])) : '';
$endTimeValue = $batch['end_time'] ? date('H:i', strtotime($batch['end_time'])) : '';

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Edit Batch</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Batch Details</h5>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Batch Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo e($batch['name']); ?>" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Course</label>
                            <select name="course_id" class="form-select" required>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo (int)$course['id']; ?>" <?php echo (int)$batch['course_id'] === (int)$course['id'] ? 'selected' : ''; ?>><?php echo e($course['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Faculty</label>
                            <select name="faculty_id" class="form-select" required>
                                <?php foreach ($faculty as $member): ?>
                                    <option value="<?php echo (int)$member['id']; ?>" <?php echo (int)$batch['faculty_id'] === (int)$member['id'] ? 'selected' : ''; ?>><?php echo e($member['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="<?php echo e($startTimeValue); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="<?php echo e($endTimeValue); ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="update_batch" class="btn btn-primary mt-3">Update Batch</button>
                    <a href="<?php echo BASE_URL; ?>/admin/batches/index.php" class="btn btn-link">Back</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Assign Students</h5>
                <form method="post">
                    <?php if ($students): ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Assign</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="students[]" value="<?php echo (int)$student['id']; ?>" <?php echo isset($assignedLookup[$student['id']]) ? 'checked' : ''; ?>>
                                            </td>
                                            <td><?php echo e($student['name']); ?></td>
                                            <td><?php echo e($student['email']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="mb-0">No students found.</p>
                    <?php endif; ?>
                    <button type="submit" name="update_students" class="btn btn-primary mt-2">Update Students</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
