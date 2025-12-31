<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Batch Timetable | Aayug Academy';
$message = '';
$error = '';
// Valid days used for validation and ordering.
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$filterBatch = filter_input(INPUT_GET, 'batch_id', FILTER_VALIDATE_INT);

$batches = $pdo->query("SELECT id, name FROM batches ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batchId = filter_input(INPUT_POST, 'batch_id', FILTER_VALIDATE_INT);
    $day = trim($_POST['day'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $startTime = trim($_POST['start_time'] ?? '');
    $endTime = trim($_POST['end_time'] ?? '');

    if (!$batchId || $day === '' || $subject === '' || $startTime === '' || $endTime === '') {
        $error = 'Please fill all fields.';
    } elseif (!in_array($day, $days, true)) {
        $error = 'Please select a valid day.';
    } elseif (strtotime($startTime) >= strtotime($endTime)) {
        $error = 'End time must be after start time.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO timetables (batch_id, day, subject, start_time, end_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$batchId, $day, $subject, $startTime, $endTime]);
        $message = 'Timetable entry added.';
    }
}

$sql = "SELECT t.id, t.day, t.subject, t.start_time, t.end_time, b.name AS batch_name, b.id AS batch_id
    FROM timetables t
    JOIN batches b ON b.id = t.batch_id";
$params = [];
if ($filterBatch) {
    $sql .= " WHERE t.batch_id = ?";
    $params[] = $filterBatch;
}
$sql .= " ORDER BY FIELD(t.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.start_time, b.name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$timetables = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Batch Timetable</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<?php if (!$batches): ?>
    <div class="alert alert-warning">Create a batch before adding timetable entries.</div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold">Add Timetable Entry</h5>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Batch</label>
                        <select name="batch_id" class="form-select" required>
                            <option value="">Select batch</option>
                            <?php foreach ($batches as $batch): ?>
                                <option value="<?php echo (int)$batch['id']; ?>"><?php echo e($batch['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Day</label>
                            <select name="day" class="form-select" required>
                                <option value="">Select day</option>
                                <?php foreach ($days as $day): ?>
                                    <option value="<?php echo e($day); ?>"><?php echo e($day); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required>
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
                    <button type="submit" class="btn btn-primary mt-3">Add Entry</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h5 class="fw-bold mb-0">Timetable Entries</h5>
                    <form method="get" class="d-flex gap-2">
                        <select name="batch_id" class="form-select form-select-sm">
                            <option value="">All batches</option>
                            <?php foreach ($batches as $batch): ?>
                                <option value="<?php echo (int)$batch['id']; ?>" <?php echo $filterBatch === (int)$batch['id'] ? 'selected' : ''; ?>><?php echo e($batch['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Batch</th>
                                <th>Subject</th>
                                <th>Timing</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($timetables): ?>
                                <?php foreach ($timetables as $entry): ?>
                                    <tr>
                                        <td><?php echo e($entry['day']); ?></td>
                                        <td><?php echo e($entry['batch_name']); ?></td>
                                        <td><?php echo e($entry['subject']); ?></td>
                                        <td><?php echo e(date('g:i A', strtotime($entry['start_time']))); ?> - <?php echo e(date('g:i A', strtotime($entry['end_time']))); ?></td>
                                        <td>
                                            <form method="post" action="<?php echo BASE_URL; ?>/admin/timetables/delete.php" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo (int)$entry['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this entry?');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No timetable entries found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
