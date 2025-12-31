<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Enquiries | Aayug Academy';
$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? 'all';
$conditions = [];
$params = [];

if ($search !== '') {
    $term = '%' . $search . '%';
    $conditions[] = "(name LIKE ? OR email LIKE ? OR subject LIKE ?)";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($status === 'pending') {
    $conditions[] = "replied_at IS NULL";
} elseif ($status === 'replied') {
    $conditions[] = "replied_at IS NOT NULL";
}

$sql = "SELECT id, name, email, subject, created_at, replied_at FROM contact_messages";
if ($conditions) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="mb-0">Contact Enquiries</h2>
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search enquiries" value="<?php echo e($search); ?>">
        <select name="status" class="form-select form-select-sm">
            <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All</option>
            <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Replied</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
    </form>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td><?php echo e($message['name']); ?></td>
                            <td><?php echo e($message['email']); ?></td>
                            <td><?php echo e($message['subject']); ?></td>
                            <td><?php echo e(date('d M Y', strtotime($message['created_at']))); ?></td>
                            <td>
                                <?php if ($message['replied_at']): ?>
                                    <span class="badge bg-success">Replied</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/contacts/view.php?id=<?php echo (int)$message['id']; ?>">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
