<?php
function getAllNews($conn){
    $sql = "SELECT * FROM news ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getNewsById($conn, $id){
    $sql = "SELECT * FROM news WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}
?>