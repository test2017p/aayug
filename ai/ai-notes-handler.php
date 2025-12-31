<?php
include("../config/ai-config.php");

$data = json_decode(file_get_contents("php://input"), true);
$topic = trim($data["topic"] ?? "");

if ($topic === "") {
  echo json_encode(["notes" => "Please enter a topic"]);
  exit;
}

$prompt = "
Create clean study notes for the topic below.

Rules:
- DO NOT use markdown
- DO NOT use ** or *
- Use simple headings with plain text
- Use normal line breaks
- Simple student-friendly language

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
  CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

$notes = $result["choices"][0]["message"]["content"] ?? "Unable to generate notes";

$notes = trim($notes);
echo json_encode(["notes" => $notes]);

