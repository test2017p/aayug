<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

$unreadCount = 0;
if (is_student_logged_in()) {
    $unreadStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE student_id = ? AND is_read = 0");
    $unreadStmt->execute([(int)$_SESSION['student_id']]);
    $unreadCount = (int)$unreadStmt->fetchColumn();
}

$pageTitle = $pageTitle ?? 'Aayug Academy';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body<?php echo $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : ''; ?>>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>/index.php">Aayug Academy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/faculty.php">Faculty</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/contact.php">Contact</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (is_student_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?php echo BASE_URL; ?>/student/notifications.php" aria-label="Notifications">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                                <path d="M8 16a2 2 0 0 0 1.985-1.75H6.015A2 2 0 0 0 8 16z"/>
                                <path d="M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258a.5.5 0 0 0 .46.6h9.324a.5.5 0 0 0 .46-.6c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12H1.78C2.428 10.37 3 7.99 3 6a5 5 0 1 1 10 0c0 1.99.572 4.37 1.22 6z"/>
                            </svg>
                            <?php if ($unreadCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $unreadCount; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Student Panel</a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/notifications.php">Notifications</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/courses.php">My Courses</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/materials.php">Study Materials</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/fees.php">Fees</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/attendance.php">Attendance</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/timetable.php">Timetable</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/profile.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/student/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/student-login.php">Student Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/student-register.php">Register</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/admin/login.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
</nav>
