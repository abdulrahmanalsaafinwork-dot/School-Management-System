
<?php
session_start();

if (!isset($_SESSION['admin_id'], $_SESSION['role']) ||
    $_SESSION['role'] !== 'Admin') {
    header("Location: ../../login.php");
    exit;
}

if (
    isset($_POST['school_name']) &&
    isset($_POST['slogan']) &&
    isset($_POST['current_year']) &&
    isset($_POST['current_semester'])
) {
    require_once '../../DB_connection.php';

    $school_name = trim($_POST['school_name']);
    $slogan = trim($_POST['slogan']);
    $current_year = trim($_POST['current_year']);
    $current_semester = trim($_POST['current_semester']);

    if ($school_name === '') {
        header("Location: ../settings.php?error=" . urlencode("School name is required"));
        exit;
    }

    if ($current_year === '') {
        header("Location: ../settings.php?error=" . urlencode("Current year is required"));
        exit;
    }

    if ($current_semester === '') {
        header("Location: ../settings.php?error=" . urlencode("Current semester is required"));
        exit;
    }

    try {
        $id = 1;

        $sql = "UPDATE setting
                SET current_year = ?,
                    current_semester = ?,
                    school_name = ?,
                    slogan = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $current_year,
            $current_semester,
            $school_name,
            $slogan,
            $id
        ]);

        header("Location: ../settings.php?success=" .
            urlencode("Settings updated successfully"));
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());

        header("Location: ../settings.php?error=" .
            urlencode("Failed to update settings. Please try again."));
        exit;
    }

} else {
    header("Location: ../settings.php?error=" .
        urlencode("Missing form data. Please submit all required fields."));
    exit;
}
