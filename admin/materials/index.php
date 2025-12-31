<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Study Materials | Aayug Academy';
$message = '';
$error = '';
$search = trim($_GET['q'] ?? '');
$filterCourse = filter_input(INPUT_GET, 'course_id', FILTER_VALIDATE_INT);

$courses = $pdo->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $maxFileSize = 5 * 1024 * 1024;

    if (!$courseId || $title === '' || empty($_FILES['file']['name'])) {
        $error = 'Please complete all fields and upload a PDF file.';
    } else {
        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Failed to upload the file.';
        } elseif ($file['size'] > $maxFileSize) {
            $error = 'File size must be 5 MB or less.';
        } elseif ($ext !== 'pdf') {
            $error = 'Only PDF files are allowed.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);
            if ($mimeType !== 'application/pdf') {
                $error = 'Only PDF files are allowed.';
            }
        }

        if ($error === '') {
            $uploadDir = __DIR__ . '/../../uploads/materials';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            try {
                $suffix = bin2hex(random_bytes(8));
            } catch (Exception $e) {
                $suffix = uniqid();
            }
            $fileName = 'material_' . $suffix . '.pdf';
            $destination = $uploadDir . '/' . $fileName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $path = 'uploads/materials/' . $fileName;
                $stmt = $pdo->prepare("INSERT INTO study_materials (course_id, title, file_path) VALUES (?, ?, ?)");
                $stmt->execute([$courseId, $title, $path]);
                // Notify students enrolled in this course.
                $studentStmt = $pdo->prepare("SELECT DISTINCT student_id FROM enrollments WHERE course_id = ?");
                $studentStmt->execute([$courseId]);
                $studentIds = $studentStmt->fetchAll(PDO::FETCH_COLUMN);
                if ($studentIds) {
                    $notify = $pdo->prepare("INSERT INTO notifications (student_id, title, message) VALUES (?, ?, ?)");
                    $noticeTitle = 'New Study Material: ' . $title;
                    $noticeMessage = 'A new study material has been uploaded for your course.';
                    foreach ($studentIds as $studentId) {
                        $notify->execute([(int)$studentId, $noticeTitle, $noticeMessage]);
                    }
                }
                $message = 'Study material uploaded successfully.';
            } else {
                $error = 'Failed to upload the file.';
            }
        }
    }
}

$materialsSql = "SELECT sm.id, sm.title, sm.file_path, sm.created_at, c.title AS course_title
    FROM study_materials sm
    JOIN courses c ON c.id = sm.course_id";
$materialsConditions = [];
$materialsParams = [];

if ($search !== '') {
    $term = '%' . $search . '%';
    $materialsConditions[] = "(sm.title LIKE ? OR c.title LIKE ?)";
    $materialsParams[] = $term;
    $materialsParams[] = $term;
}

if ($filterCourse) {
    $materialsConditions[] = "sm.course_id = ?";
    $materialsParams[] = $filterCourse;
}

if ($materialsConditions) {
    $materialsSql .= " WHERE " . implode(' AND ', $materialsConditions);
}

$materialsSql .= " ORDER BY sm.created_at DESC";
$materialsStmt = $pdo->prepare($materialsSql);
$materialsStmt->execute($materialsParams);
$materials = $materialsStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2 class="mb-4">Study Materials</h2>
<?php if ($message): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold">Upload Material</h5>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">Select a course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo (int)$course['id']; ?>"><?php echo e($course['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">PDF File</label>
                        <input type="file" name="file" class="form-control" accept=".pdf" required>
                    </div>
                    <small class="text-muted d-block mb-3">Only PDF files up to 5 MB.</small>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="fw-bold mb-0">Uploaded Materials</h5>
                    <form method="get" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search materials" value="<?php echo e($search); ?>">
                        <select name="course_id" class="form-select form-select-sm">
                            <option value="">All courses</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo (int)$course['id']; ?>" <?php echo $filterCourse === (int)$course['id'] ? 'selected' : ''; ?>><?php echo e($course['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Uploaded</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materials as $material): ?>
                                <tr>
                                    <td><?php echo e($material['title']); ?></td>
                                    <td><?php echo e($material['course_title']); ?></td>
                                    <td><?php echo e(date('d M Y', strtotime($material['created_at']))); ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL . '/' . e($material['file_path']); ?>" download>Download</a>
                                        <form method="post" action="<?php echo BASE_URL; ?>/admin/materials/delete.php" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo (int)$material['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this material?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
