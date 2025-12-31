<?php
session_start();

if (!isset($_SESSION['student_id'])) {
  echo json_encode([
    "error" => "LOGIN_REQUIRED"
  ]);
  exit;
}

if ($_SESSION['is_premium'] != 1) {
  echo json_encode([
    "error" => "PREMIUM_REQUIRED"
  ]);
  exit;
}
