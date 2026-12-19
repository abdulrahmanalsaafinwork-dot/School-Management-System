<?php
include 'ai_config.php'; // DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    $user_message = $data["user_message"] ?? "";
    $bot_response = $data["bot_response"] ?? "";

    if (!empty($user_message) && !empty($bot_response)) {
        $stmt = $conn->prepare("INSERT INTO chat_history (user_message, bot_response, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $user_message, $bot_response);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Missing fields"]);
    }
}
?>
