<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = $pageTitle ?? 'Admin Panel | Aayug Academy';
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
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-lg-2 sidebar p-0">
            <div class="px-3 py-3 text-white fw-bold">Aayug Admin</div>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/admin/courses/index.php">Courses</a>
            <a href="<?php echo BASE_URL; ?>/admin/batches/index.php">Batches</a>
            <a href="<?php echo BASE_URL; ?>/admin/timetables/index.php">Timetable</a>
            <a href="<?php echo BASE_URL; ?>/admin/attendance/index.php">Attendance</a>
            <a href="<?php echo BASE_URL; ?>/admin/attendance/reports.php">Attendance Reports</a>
            <a href="<?php echo BASE_URL; ?>/admin/fees/index.php">Fees Setup</a>
            <a href="<?php echo BASE_URL; ?>/admin/payments/index.php">Payments</a>
            <a href="<?php echo BASE_URL; ?>/admin/notifications/index.php">Notifications</a>
            <a href="<?php echo BASE_URL; ?>/admin/faculty/index.php">Faculty</a>
            <a href="<?php echo BASE_URL; ?>/admin/students/index.php">Students</a>
            <a href="<?php echo BASE_URL; ?>/admin/materials/index.php">Study Materials</a>
            <a href="<?php echo BASE_URL; ?>/admin/announcements/index.php">Announcements</a>
            <a href="<?php echo BASE_URL; ?>/admin/contacts/index.php">Enquiries</a>
            <a href="<?php echo BASE_URL; ?>/admin/change-password.php">Change Password</a>
            <a href="<?php echo BASE_URL; ?>/admin/logout.php">Logout</a>
        </nav>
        <main class="col-lg-10 p-4">
