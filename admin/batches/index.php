<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Manage Batches | Aayug Academy';

$batches = $pdo->query("SELECT b.id, b.name, b.start_time, b.end_time, c.title AS course_title, f.name AS faculty_name,
    (SELECT COUNT(*) FROM batch_students bs WHERE bs.batch_id = b.id) AS student_count
    FROM batches b
    JOIN courses c ON c.id = b.course_id
    JOIN faculty f ON f.id = b.faculty_id
    ORDER BY b.created_at DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Batches</h2>
    <a href="<?php echo BASE_URL; ?>/admin/batches/create.php" class="btn btn-primary">Add Batch</a>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Batch</th>
                        <th>Course</th>
                        <th>Faculty</th>
                        <th>Timing</th>
                        <th>Students</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($batches): ?>
                        <?php foreach ($batches as $batch): ?>
                            <tr>
                                <td><?php echo e($batch['name']); ?></td>
                                <td><?php echo e($batch['course_title']); ?></td>
                                <td><?php echo e($batch['faculty_name']); ?></td>
                                <td><?php echo e(date('g:i A', strtotime($batch['start_time']))); ?> - <?php echo e(date('g:i A', strtotime($batch['end_time']))); ?></td>
                                <td><?php echo (int)$batch['student_count']; ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/batches/edit.php?id=<?php echo (int)$batch['id']; ?>">Edit</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/timetables/index.php?batch_id=<?php echo (int)$batch['id']; ?>">Timetable</a>
                                    <form method="post" action="<?php echo BASE_URL; ?>/admin/batches/delete.php" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo (int)$batch['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this batch?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No batches created yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
