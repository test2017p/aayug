<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


include("../config/ai-config.php");
$conn = new mysqli("localhost", "root", "", "aayug_academy");
if ($conn->connect_error) {
  die("DB Error");
}

$ip = $_SERVER['REMOTE_ADDR'];
$today = date("Y-m-d");
$dailyLimit = 20;

// Check usage
$stmt = $conn->prepare(
  "SELECT request_count FROM ai_usage WHERE ip_address=? AND usage_date=?"
);
$stmt->bind_param("ss", $ip, $today);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  if ($row["request_count"] >= $dailyLimit) {
    echo json_encode([
      "answer" => "🚫 Daily AI limit reached. Please try again tomorrow."
    ]);
    exit;
  } else {
    $stmt = $conn->prepare(
      "UPDATE ai_usage SET request_count = request_count + 1 
       WHERE ip_address=? AND usage_date=?"
    );
    $stmt->bind_param("ss", $ip, $today);
    $stmt->execute();
  }
} else {
  $stmt = $conn->prepare(
    "INSERT INTO ai_usage (ip_address, usage_date, request_count) 
     VALUES (?, ?, 1)"
  );
  $stmt->bind_param("ss", $ip, $today);
  $stmt->execute();
}


$data = json_decode(file_get_contents("php://input"), true);
$question = trim($data["question"] ?? "");

if ($question === "") {
  echo json_encode(["answer" => "Please ask a question 🙂"]);
  exit;
}

$payload = [
  "model" => "openai/gpt-oss-120b",
  "messages" => [
    [
      "role" => "system",
      "content" => "You are a friendly teacher. Explain concepts in very simple student language."
    ],
    [
      "role" => "user",
      "content" => $question
    ]
  ],
  "temperature" => 0.7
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

if (curl_errno($ch)) {
  echo json_encode(["answer" => "Network error. Please try again."]);
  curl_close($ch);
  exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

/* 🔍 DEBUG SAFETY */
if ($httpCode !== 200) {
  $msg = $result["error"]["message"] ?? "Groq API error ($httpCode)";
  echo json_encode(["answer" => $msg]);
  exit;
}

/* ✅ MAIN SUCCESS PATH */
if (isset($result["choices"][0]["message"]["content"])) {
  $answer = trim($result["choices"][0]["message"]["content"]);

// SAVE CHAT HISTORY
$stmt = $conn->prepare(
  "INSERT INTO ai_chat_history (ip_address, user_message, ai_reply)
   VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $ip, $question, $answer);
$stmt->execute();

echo json_encode([
  "answer" => $answer
]);
exit;

}

/* 🧯 FALLBACK (SHOULD RARELY HAPPEN) */
echo json_encode([
  "answer" => "AI is temporarily overloaded. Please try again in 10 seconds."
]);
