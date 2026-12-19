<?php
// get_faqs.php
include 'ai_config.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM faqs ORDER BY category, id";
$result = $conn->query($sql);

$faqs = [];
while ($row = $result->fetch_assoc()) {
    $faqs[$row['category']][] = [
        "id" => $row['id'],
        "question" => $row['question'],
        "answer" => $row['answer']
    ];
}

echo json_encode($faqs);

$conn->close();
?>
