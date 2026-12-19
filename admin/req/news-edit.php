<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../logout.php");
    exit;
}

if (!isset($_POST['id'], $_POST['title'], $_POST['content'])) {
    header("Location: ../settings.php?error=Missing+fields");
    exit;
}

include '../../DB_connection.php';

$id = intval($_POST['id']);
$title = trim($_POST['title']);
$content = trim($_POST['content']);
$image = $_FILES['image'] ?? null;

if ($title === '' || $content === '') {
    header("Location: ../settings.php?error=Title+and+content+required");
    exit;
}

// fetch existing image name
$old = $conn->prepare("SELECT image FROM news WHERE id = ? LIMIT 1");
$old->execute([$id]);
$oldRow = $old->fetch();

$uploadDir = __DIR__ . '/../../uploads/news/';
if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);

$newImageName = $oldRow['image'];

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
    $newImageName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $target = $uploadDir . $newImageName;
    if (!move_uploaded_file($image['tmp_name'], $target)) {
        header("Location: ../settings.php?error=Failed+to+save+image");
        exit;
    }
    if (!empty($oldRow['image']) && file_exists($uploadDir . $oldRow['image'])) {
        @unlink($uploadDir . $oldRow['image']);
    }
}

$sql = "UPDATE news SET title = ?, content = ?, image = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$title, $content, $newImageName, $id]);

header("Location: ../settings.php?success=News+updated");
exit;
?>