<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Manage Students | Aayug Academy';
$message = '';
$search = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $delete = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $delete->execute([$id]);
        $message = 'Student removed successfully.';
    }
}

if ($search !== '') {
    $term = '%' . $search . '%';
    $stmt = $pdo->prepare("SELECT id, name, email, phone, created_at FROM students WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$term, $term, $term]);
    $students = $stmt->fetchAll();
} else {
    $students = $pdo->query("SELECT id, name, email, phone, created_at FROM students ORDER BY created_at DESC")->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="mb-0">Students</h2>
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search students" value="<?php echo e($search); ?>">
        <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
    </form>
</div>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo e($student['name']); ?></td>
                            <td><?php echo e($student['email']); ?></td>
                            <td><?php echo e($student['phone']); ?></td>
                            <td><?php echo e(date('d M Y', strtotime($student['created_at']))); ?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this student?');">Delete</button>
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
