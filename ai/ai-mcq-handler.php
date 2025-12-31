<?php
header("Content-Type: application/json");

include("../config/ai-config.php");

$data = json_decode(file_get_contents("php://input"), true);
$topic = trim($data["topic"] ?? "");

if ($topic === "") {
  echo json_encode(["mcq" => "Please enter a topic."]);
  exit;
}

$prompt = "
Generate 5 multiple choice questions for the topic below.

STRICT FORMAT (FOLLOW EXACTLY):

1. Question text
A) option
B) option
C) option
D) option
Correct Answer: A

2. Question text
A) option
B) option
C) option
D) option
Correct Answer: B

Rules:
- Always include the question line starting with number
- Always include 'Correct Answer: X'
- No explanations
- Plain text only

Topic:
$topic
";



$payload = [
  "model" => "openai/gpt-oss-120b",
  "messages" => [
    ["role" => "user", "content" => $prompt]
  ],
  "temperature" => 0.6
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer " . GROQ_API_KEY,
    "Content-Type: application/json"
  ],
  CURLOPT_POSTFIELDS => json_encode($payload),
  CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (!isset($result["choices"][0]["message"]["content"])) {
  echo json_encode(["mcq" => "AI response error. Try again."]);
  exit;
}

echo json_encode([
  "mcq" => $result["choices"][0]["message"]["content"]
]);
