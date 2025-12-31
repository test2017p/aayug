<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$pageTitle = 'My Timetable | Aayug Academy';
$studentId = (int)$_SESSION['student_id'];

$batchStmt = $pdo->prepare("SELECT b.name, b.start_time, b.end_time, c.title AS course_title, f.name AS faculty_name
    FROM batches b
    JOIN batch_students bs ON bs.batch_id = b.id
    JOIN courses c ON c.id = b.course_id
    JOIN faculty f ON f.id = b.faculty_id
    WHERE bs.student_id = ?
    ORDER BY b.name");
$batchStmt->execute([$studentId]);
$batches = $batchStmt->fetchAll();

// Fetch weekly timetable entries for the student's assigned batches.
$timetableStmt = $pdo->prepare("SELECT t.day, t.subject, t.start_time, t.end_time, b.name AS batch_name
    FROM timetables t
    JOIN batches b ON b.id = t.batch_id
    JOIN batch_students bs ON bs.batch_id = b.id
    WHERE bs.student_id = ?
    ORDER BY FIELD(t.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.start_time, b.name");
$timetableStmt->execute([$studentId]);
$timetables = $timetableStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Weekly Timetable</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Assigned Batches</h5>
                <?php if ($batches): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($batches as $batch): ?>
                            <li class="list-group-item">
                                <div class="fw-bold"><?php echo e($batch['name']); ?></div>
                                <small class="text-muted">
                                    <?php echo e($batch['course_title']); ?> • <?php echo e($batch['faculty_name']); ?> •
                                    <?php echo e(date('g:i A', strtotime($batch['start_time']))); ?> - <?php echo e(date('g:i A', strtotime($batch['end_time']))); ?>
                                </small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">No batches assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold">Timetable Entries</h5>
                <?php if ($timetables): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Batch</th>
                                    <th>Subject</th>
                                    <th>Timing</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($timetables as $entry): ?>
                                    <tr>
                                        <td><?php echo e($entry['day']); ?></td>
                                        <td><?php echo e($entry['batch_name']); ?></td>
                                        <td><?php echo e($entry['subject']); ?></td>
                                        <td><?php echo e(date('g:i A', strtotime($entry['start_time']))); ?> - <?php echo e(date('g:i A', strtotime($entry['end_time']))); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="mb-0">No timetable entries available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
