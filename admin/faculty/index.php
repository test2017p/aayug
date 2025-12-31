<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Manage Faculty | Aayug Academy';
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $term = '%' . $search . '%';
    $stmt = $pdo->prepare("SELECT id, name, qualification, experience, photo FROM faculty WHERE name LIKE ? OR qualification LIKE ? OR experience LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$term, $term, $term]);
    $faculty = $stmt->fetchAll();
} else {
    $faculty = $pdo->query("SELECT id, name, qualification, experience, photo FROM faculty ORDER BY created_at DESC")->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="mb-0">Faculty</h2>
    <div class="d-flex gap-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search faculty" value="<?php echo e($search); ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
        </form>
        <a href="<?php echo BASE_URL; ?>/admin/faculty/create.php" class="btn btn-primary btn-sm">Add Faculty</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Qualification</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faculty as $member): ?>
                        <tr>
                            <td><img src="<?php echo BASE_URL . '/' . e($member['photo']); ?>" alt="<?php echo e($member['name']); ?>" width="60"></td>
                            <td><?php echo e($member['name']); ?></td>
                            <td><?php echo e($member['qualification']); ?></td>
                            <td><?php echo e($member['experience']); ?></td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/faculty/edit.php?id=<?php echo (int)$member['id']; ?>">Edit</a>
                                <form method="post" action="<?php echo BASE_URL; ?>/admin/faculty/delete.php" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo (int)$member['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this faculty member?');">Delete</button>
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
