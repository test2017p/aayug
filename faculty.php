<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Faculty | Aayug Academy';

$stmt = $pdo->query("SELECT name, photo, qualification, experience, bio FROM faculty ORDER BY name");
$faculty = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Meet Our Faculty</h2>
        <div class="row g-4">
            <?php foreach ($faculty as $member): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="<?php echo BASE_URL . '/' . e($member['photo']); ?>" class="card-img-top" alt="<?php echo e($member['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($member['name']); ?></h5>
                            <p class="mb-1"><strong>Qualification:</strong> <?php echo e($member['qualification']); ?></p>
                            <p class="mb-1"><strong>Experience:</strong> <?php echo e($member['experience']); ?></p>
                            <p class="card-text"><?php echo e($member['bio']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
