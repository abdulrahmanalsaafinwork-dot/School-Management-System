<?php

session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../logout.php");
    exit;
}

if (!isset($_POST['title'], $_POST['content'])) {
    header("Location: ../settings.php?error=Missing+fields");
    exit;
}

include '../../DB_connection.php';

$title = trim($_POST['title']);
$content = trim($_POST['content']);
$image = $_FILES['image'] ?? null;

if ($title === '') {
    header("Location: ../settings.php?error=Title+is+required");
    exit;
}
if ($content === '') {
    header("Location: ../settings.php?error=Content+is+required");
    exit;
}

$uploadDir = __DIR__ . '/../../uploads/news/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$imageName = null;
if ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($image['error'] !== UPLOAD_ERR_OK) {
        header("Location: ../settings.php?error=Image+upload+failed");
        exit;
    }
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $image['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) {
        header("Location: ../settings.php?error=Invalid+image+type");
        exit;
    }
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $imageName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $target = $uploadDir . $imageName;
    if (!move_uploaded_file($image['tmp_name'], $target)) {
        header("Location: ../settings.php?error=Failed+to+save+image");
        exit;
    }
}

$sql = "INSERT INTO news (title, content, image) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$title, $content, $imageName]);

header("Location: ../settings.php?success=News+added");
exit;
?>