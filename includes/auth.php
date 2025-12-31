<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function is_student_logged_in(): bool
{
    return isset($_SESSION['student_id']);
}

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_student(): void
{
    if (!is_student_logged_in()) {
        header('Location: ' . BASE_URL . '/student-login.php');
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}
