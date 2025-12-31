<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Announcements | Aayug Academy';
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $term = '%' . $search . '%';
    $stmt = $pdo->prepare("SELECT id, title, created_at FROM announcements WHERE title LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$term]);
    $announcements = $stmt->fetchAll();
} else {
    $announcements = $pdo->query("SELECT id, title, created_at FROM announcements ORDER BY created_at DESC")->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="mb-0">Announcements</h2>
    <div class="d-flex gap-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search announcements" value="<?php echo e($search); ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
        </form>
        <a href="<?php echo BASE_URL; ?>/admin/announcements/create.php" class="btn btn-primary btn-sm">Add Announcement</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($announcements as $announcement): ?>
                        <tr>
                            <td><?php echo e($announcement['title']); ?></td>
                            <td><?php echo e(date('d M Y', strtotime($announcement['created_at']))); ?></td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/announcements/edit.php?id=<?php echo (int)$announcement['id']; ?>">Edit</a>
                                <form method="post" action="<?php echo BASE_URL; ?>/admin/announcements/delete.php" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo (int)$announcement['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this announcement?');">Delete</button>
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
