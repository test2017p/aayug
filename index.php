<?php
require_once __DIR__ . '/config/db.php';

$pageTitle = 'Home | Aayug Academy';

$stmt = $pdo->query("SELECT id, title, description, duration, fee, level FROM courses ORDER BY created_at DESC LIMIT 3");
$courses = $stmt->fetchAll();

$testimonials = [
    [
        'name' => 'Riya Kapoor',
        'text' => 'The mentors are approachable and the study plan keeps you on track every week.',
        'score' => '98 percentile in JEE Main'
    ],
    [
        'name' => 'Kabir Mehta',
        'text' => 'Concept clarity improved a lot with the doubt sessions and topic-wise tests.',
        'score' => 'NEET 650+'
    ],
    [
        'name' => 'Priya Nair',
        'text' => 'The revision workshops helped me ace the board exams with confidence.',
        'score' => 'Class 12 PCM 92%'
    ]
];

$reasons = [
    'Personalized mentoring with weekly goal tracking',
    'Dedicated test series for board and competitive exams',
    'Small batch sizes for focused learning',
    'Structured notes and printable study materials'
];

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 reveal">
                <h1 class="display-5 fw-bold">Aayug Academy</h1>
                <p class="lead">Your trusted coaching partner for boards, JEE, and NEET success.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-lg" href="<?php echo BASE_URL; ?>/courses.php">Explore Courses</a>
                    <a class="btn btn-outline-light btn-lg" href="<?php echo BASE_URL; ?>/contact.php">Get Guidance</a>
                </div>
            </div>
            <div class="col-lg-6 reveal" style="--delay: 0.08s;">
                <div class="highlight text-dark">
                    <h5 class="fw-bold">2025 Results Snapshot</h5>
                    <ul class="mb-0">
                        <li>120+ students scored above 90% in boards.</li>
                        <li>38 selections in top engineering colleges.</li>
                        <li>NEET mentoring with 1:1 feedback sessions.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title reveal">Popular Courses</h2>
        <div class="row g-4">
            <?php if ($courses): ?>
                <?php foreach ($courses as $index => $course): ?>
                    <div class="col-md-4 reveal" style="--delay: <?php echo number_format($index * 0.05, 2); ?>s;">
                        <div class="card h-100">
                            <div class="card-body">
                                <span class="badge badge-level mb-3"><?php echo e($course['level']); ?></span>
                                <h5 class="card-title"><?php echo e($course['title']); ?></h5>
                                <p class="card-text"><?php echo e(substr($course['description'], 0, 120)); ?>...</p>
                                <p class="mb-2"><strong>Duration:</strong> <?php echo e($course['duration']); ?></p>
                                <p class="mb-3"><strong>Fee:</strong> Rs. <?php echo e(number_format((float)$course['fee'], 2)); ?></p>
                                <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/course-details.php?id=<?php echo (int)$course['id']; ?>">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No courses available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title reveal">Why Choose Aayug Academy</h2>
        <div class="row g-4">
            <?php foreach ($reasons as $index => $reason): ?>
                <div class="col-md-6 reveal" style="--delay: <?php echo number_format($index * 0.05, 2); ?>s;">
                    <div class="highlight">
                        <p class="mb-0"><?php echo e($reason); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title reveal">Student Stories</h2>
        <div class="row g-4">
            <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="col-md-4 reveal" style="--delay: <?php echo number_format($index * 0.05, 2); ?>s;">
                    <div class="testimonial h-100">
                        <p class="mb-3">"<?php echo e($testimonial['text']); ?>"</p>
                        <h6 class="fw-bold mb-0"><?php echo e($testimonial['name']); ?></h6>
                        <small><?php echo e($testimonial['score']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="section-title reveal">Ready to start your journey?</h2>
        <p class="mb-4 reveal" style="--delay: 0.06s;">Talk to our counsellors to get a personalized learning plan.</p>
        <a class="btn btn-lg btn-primary reveal" style="--delay: 0.12s;" href="<?php echo BASE_URL; ?>/contact.php">Book a Free Consultation</a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });
    reveals.forEach(el => observer.observe(el));
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
