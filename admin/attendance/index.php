<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Attendance | Aayug Academy';
$message = '';
$error = '';

$batches = $pdo->query("SELECT id, name FROM batches ORDER BY name")->fetchAll();
$selectedBatch = filter_input(INPUT_GET, 'batch_id', FILTER_VALIDATE_INT);
$selectedDate = trim($_GET['attendance_date'] ?? '');

$students = [];
if ($selectedBatch && $selectedDate) {
    $dateValid = DateTime::createFromFormat('Y-m-d', $selectedDate) !== false;
    if ($dateValid) {
        $stmt = $pdo->prepare("SELECT s.id, s.name, s.email
            FROM students s
            JOIN batch_students bs ON bs.student_id = s.id
            WHERE bs.batch_id = ?
            ORDER BY s.name");
        $stmt->execute([$selectedBatch]);
        $students = $stmt->fetchAll();
    } else {
        $error = 'Please select a valid date.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batchId = filter_input(INPUT_POST, 'batch_id', FILTER_VALIDATE_INT);
    $attendanceDate = trim($_POST['attendance_date'] ?? '');
    $marked = $_POST['status'] ?? [];
    $dateValid = DateTime::createFromFormat('Y-m-d', $attendanceDate) !== false;

    if (!$batchId || !$dateValid) {
        $error = 'Please select a batch and valid date.';
    } elseif (!$marked) {
        $error = 'Please mark attendance for at least one student.';
    } else {
        $existingStmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE batch_id = ? AND attendance_date = ?");
        $existingStmt->execute([$batchId, $attendanceDate]);
        if ((int)$existingStmt->fetchColumn() > 0) {
            $error = 'Attendance already recorded for this batch and date.';
        } else {
            // Insert attendance rows only once per batch/date.
            $pdo->beginTransaction();
            try {
                $insert = $pdo->prepare("INSERT INTO attendance (batch_id, student_id, attendance_date, status) VALUES (?, ?, ?, ?)");
                foreach ($marked as $studentId => $status) {
                    $studentId = filter_var($studentId, FILTER_VALIDATE_INT);
                    $status = $status === 'Present' ? 'Present' : 'Absent';
                    if ($studentId) {
                        $insert->execute([$batchId, $studentId, $attendanceDate, $status]);
                    }
                }
                $pdo->commit();
                $message = 'Attendance saved successfully.';
            } catch (PDOException $ex) {
                $pdo->rollBack();
                $error = 'Failed to save attendance.';
            }
        }
    }

    $selectedBatch = $batchId;
    $selectedDate = $attendanceDate;
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Attendance</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Batch</label>
                <select name="batch_id" class="form-select" required>
                    <option value="">Select batch</option>
                    <?php foreach ($batches as $batch): ?>
                        <option value="<?php echo (int)$batch['id']; ?>" <?php echo $selectedBatch === (int)$batch['id'] ? 'selected' : ''; ?>>
                            <?php echo e($batch['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Date</label>
                <input type="date" name="attendance_date" class="form-control" value="<?php echo e($selectedDate); ?>" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary w-100">Load</button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedBatch && $selectedDate && $students): ?>
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold">Mark Attendance</h5>
            <form method="post">
                <input type="hidden" name="batch_id" value="<?php echo (int)$selectedBatch; ?>">
                <input type="hidden" name="attendance_date" value="<?php echo e($selectedDate); ?>">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo e($student['name']); ?></td>
                                    <td><?php echo e($student['email']); ?></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <label>
                                                <input type="radio" name="status[<?php echo (int)$student['id']; ?>]" value="Present" checked>
                                                Present
                                            </label>
                                            <label>
                                                <input type="radio" name="status[<?php echo (int)$student['id']; ?>]" value="Absent">
                                                Absent
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary">Save Attendance</button>
            </form>
        </div>
    </div>
<?php elseif ($selectedBatch && $selectedDate): ?>
    <div class="alert alert-warning">No students assigned to this batch.</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
