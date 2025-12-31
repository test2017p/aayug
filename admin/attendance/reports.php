<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Attendance Reports | Aayug Academy';
$batches = $pdo->query("SELECT id, name FROM batches ORDER BY name")->fetchAll();

$filterBatch = filter_input(INPUT_GET, 'batch_id', FILTER_VALIDATE_INT);
$startDate = trim($_GET['start_date'] ?? '');
$endDate = trim($_GET['end_date'] ?? '');
$dateValid = false;

if ($filterBatch && $startDate && $endDate) {
    $startValid = DateTime::createFromFormat('Y-m-d', $startDate) !== false;
    $endValid = DateTime::createFromFormat('Y-m-d', $endDate) !== false;
    $dateValid = $startValid && $endValid;
}

$reportRows = [];
if ($dateValid) {
    $stmt = $pdo->prepare("SELECT s.id, s.name, s.email,
        COUNT(a.id) AS total_classes,
        SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS total_present
        FROM attendance a
        JOIN students s ON s.id = a.student_id
        WHERE a.batch_id = ? AND a.attendance_date BETWEEN ? AND ?
        GROUP BY s.id, s.name, s.email
        ORDER BY s.name");
    $stmt->execute([$filterBatch, $startDate, $endDate]);
    $reportRows = $stmt->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Attendance Reports</h2>
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Batch</label>
                <select name="batch_id" class="form-select" required>
                    <option value="">Select batch</option>
                    <?php foreach ($batches as $batch): ?>
                        <option value="<?php echo (int)$batch['id']; ?>" <?php echo $filterBatch === (int)$batch['id'] ? 'selected' : ''; ?>>
                            <?php echo e($batch['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo e($startDate); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo e($endDate); ?>" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary w-100">Generate</button>
            </div>
        </form>
    </div>
</div>

<?php if ($dateValid): ?>
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold">Student Attendance Summary</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reportRows): ?>
                            <?php foreach ($reportRows as $row): ?>
                                <?php
                                $total = (int)$row['total_classes'];
                                $present = (int)$row['total_present'];
                                $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
                                $badgeClass = $percentage < 75 ? 'bg-danger' : 'bg-success';
                                ?>
                                <tr>
                                    <td><?php echo e($row['name']); ?></td>
                                    <td><?php echo e($row['email']); ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $present; ?></td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo e(number_format($percentage, 2)); ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No attendance records found for this range.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php elseif ($filterBatch || $startDate || $endDate): ?>
    <div class="alert alert-danger">Please select a valid date range.</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
