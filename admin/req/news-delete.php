<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../logout.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: ../settings.php?error=Missing+id");
    exit;
}

include '../../DB_connection.php';
$uploadDir = __DIR__ . '/../../uploads/news/';

// fetch image name
$stmt = $conn->prepare("SELECT image FROM news WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row && !empty($row['image']) && file_exists($uploadDir . $row['image'])) {
    @unlink($uploadDir . $row['image']);
}

// delete row
$del = $conn->prepare("DELETE FROM news WHERE id = ?");
$del->execute([$id]);

header("Location: ../settings.php?success=News+deleted");
exit;
?>