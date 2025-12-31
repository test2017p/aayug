<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Courses | Aayug Academy';

$stmt = $pdo->query("SELECT id, title, description, duration, fee, level FROM courses ORDER BY title");
$courses = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Courses Offered</h2>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge badge-level mb-2"><?php echo e($course['level']); ?></span>
                            <h5 class="card-title"><?php echo e($course['title']); ?></h5>
                            <p class="card-text"><?php echo e(substr($course['description'], 0, 140)); ?>...</p>
                            <p class="mb-2"><strong>Duration:</strong> <?php echo e($course['duration']); ?></p>
                            <p><strong>Fee:</strong> Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></p>
                            <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/course-details.php?id=<?php echo (int)$course['id']; ?>">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
