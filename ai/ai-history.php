<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "aayug_academy");
$ip = $_SERVER['REMOTE_ADDR'];

$chats = [];
$notes = [];

// Tutor history
$res1 = $conn->query("
  SELECT user_message, ai_reply, created_at
  FROM ai_chat_history
  WHERE ip_address='$ip'
  ORDER BY created_at DESC
  LIMIT 10
");

while ($row = $res1->fetch_assoc()) {
  $chats[] = $row;
}

// Notes history
$res2 = $conn->query("
  SELECT topic, notes, created_at
  FROM ai_notes_history
  WHERE ip_address='$ip'
  ORDER BY created_at DESC
  LIMIT 5
");

while ($row = $res2->fetch_assoc()) {
  $notes[] = $row;
}

echo json_encode([
  "chats" => $chats,
  "notes" => $notes
]);
