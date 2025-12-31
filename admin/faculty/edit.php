<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Edit Faculty | Aayug Academy';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = '';
$error = '';

if (!$id) {
    header('Location: ' . BASE_URL . '/admin/faculty/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM faculty WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    header('Location: ' . BASE_URL . '/admin/faculty/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $photoPath = $member['photo'];

    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] === UPLOAD_ERR_OK && in_array($ext, $allowed, true)) {
            $fileName = 'faculty_' . time() . '.' . $ext;
            $destination = __DIR__ . '/../../uploads/faculty/' . $fileName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $photoPath = 'uploads/faculty/' . $fileName;
            }
        }
    }

    if ($name === '' || $qualification === '' || $experience === '' || $bio === '') {
        $error = 'Please fill all fields.';
    } else {
        $update = $pdo->prepare("UPDATE faculty SET name = ?, photo = ?, qualification = ?, experience = ?, bio = ? WHERE id = ?");
        $update->execute([$name, $photoPath, $qualification, $experience, $bio, $id]);
        $message = 'Faculty updated successfully.';
        $stmt->execute([$id]);
        $member = $stmt->fetch();
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Edit Faculty</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo e($member['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Qualification</label>
                <input type="text" name="qualification" class="form-control" value="<?php echo e($member['qualification']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Experience</label>
                <input type="text" name="experience" class="form-control" value="<?php echo e($member['experience']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="4" required><?php echo e($member['bio']); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Photo (optional)</label>
                <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.gif,.svg">
                <small class="text-muted">Current: <?php echo e($member['photo']); ?></small>
            </div>
            <button type="submit" class="btn btn-primary">Update Faculty</button>
            <a href="<?php echo BASE_URL; ?>/admin/faculty/index.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
