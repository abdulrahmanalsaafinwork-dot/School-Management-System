<?php
include 'ai_config.php';

// Get user message from AJAX
$data = json_decode(file_get_contents("php://input"), true);
$user_message = $data['message'] ?? "";

// Default response if nothing matches
$bot_response = "I'm sorry, I didn't understand that. Please select a category or try again.";

// Search FAQs
$stmt = $conn->prepare("SELECT answer FROM faqs WHERE question LIKE CONCAT('%', ?, '%') LIMIT 1");
$stmt->bind_param("s", $user_message);
$stmt->execute();
$stmt->bind_result($answer);

if ($stmt->fetch()) {
    $bot_response = $answer;
}
$stmt->close();

// Save conversation to chat_history
$stmt = $conn->prepare("INSERT INTO chat_history (user_message, bot_response, created_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ss", $user_message, $bot_response);
$stmt->execute();
$stmt->close();

// Return JSON
echo json_encode([
    "user_message" => $user_message,
    "bot_response" => $bot_response
]);
```
