<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'View Enquiry | Aayug Academy';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = '';
$error = '';

if (!$id) {
    header('Location: ' . BASE_URL . '/admin/contacts/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch();

if (!$contact) {
    header('Location: ' . BASE_URL . '/admin/contacts/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = trim($_POST['reply_message'] ?? '');
    if ($reply === '') {
        $error = 'Please enter a reply.';
    } else {
        $update = $pdo->prepare("UPDATE contact_messages SET reply_message = ?, replied_at = NOW() WHERE id = ?");
        $update->execute([$reply, $id]);
        $message = 'Reply saved successfully.';
        $stmt->execute([$id]);
        $contact = $stmt->fetch();
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Enquiry Details</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <p><strong>Name:</strong> <?php echo e($contact['name']); ?></p>
        <p><strong>Email:</strong> <?php echo e($contact['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo e($contact['phone']); ?></p>
        <p><strong>Subject:</strong> <?php echo e($contact['subject']); ?></p>
        <p><strong>Message:</strong> <?php echo e($contact['message']); ?></p>
        <hr>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Reply Message</label>
                <textarea name="reply_message" class="form-control" rows="4" required><?php echo e($contact['reply_message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Reply</button>
            <a href="<?php echo BASE_URL; ?>/admin/contacts/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
