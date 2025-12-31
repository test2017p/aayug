<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Manage Courses | Aayug Academy';
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $term = '%' . $search . '%';
    $stmt = $pdo->prepare("SELECT id, title, level, duration, fee FROM courses WHERE title LIKE ? OR level LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$term, $term]);
    $courses = $stmt->fetchAll();
} else {
    $courses = $pdo->query("SELECT id, title, level, duration, fee FROM courses ORDER BY created_at DESC")->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="mb-0">Courses</h2>
    <div class="d-flex gap-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search courses" value="<?php echo e($search); ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
        </form>
        <a href="<?php echo BASE_URL; ?>/admin/courses/create.php" class="btn btn-primary btn-sm">Add Course</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Level</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo e($course['title']); ?></td>
                            <td><?php echo e($course['level']); ?></td>
                            <td><?php echo e($course['duration']); ?></td>
                            <td>Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/courses/edit.php?id=<?php echo (int)$course['id']; ?>">Edit</a>
                                <form method="post" action="<?php echo BASE_URL; ?>/admin/courses/delete.php" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo (int)$course['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this course?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
