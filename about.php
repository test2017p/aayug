<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'About Us | Aayug Academy';
include __DIR__ . '/includes/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">About Aayug Academy</h2>
        <p>Aayug Academy is a coaching institute focused on delivering structured guidance for board exams and competitive entrances. We combine experienced faculty, consistent evaluation, and personal mentorship to help students gain confidence and achieve their academic goals.</p>
        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="highlight">
                    <h5 class="fw-bold">Mission</h5>
                    <p>To build disciplined learners through targeted teaching, regular assessments, and holistic mentorship.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="highlight">
                    <h5 class="fw-bold">Vision</h5>
                    <p>To be the most trusted academy for science and board exam preparation, known for results and student care.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
