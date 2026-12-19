<?php
session_start();
if (!isset($_SESSION['r_user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['role'] != 'Registrar Office') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    header("Location: student.php");
    exit;
}

include "../DB_connection.php";
include "data/student.php";
include "data/subject.php";
include "data/grade.php";
include "data/section.php";

$student_id = $_GET['student_id'];
$student = getStudentById($student_id, $conn);
if ($student == 0) {
    header("Location: student.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registrar Office - View Student</title>
<link rel="icon" href="../data_logo-removebg-preview.png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link rel="stylesheet" href="../css/style.css">

<style>
body {
    background-color: #f8f9fb;
    font-family: 'Poppins', sans-serif;
    color: #333;
    margin: 0;
    min-height: 100vh;
}
.dashboard-header {
    text-align: center;
    padding-top: 40px;
}
.dashboard-header h2 {
    color: #800000;
    font-weight: 600;
    margin-bottom: 4px;
}
.dashboard-header p {
    color: #666;
    margin-bottom: 20px;
}
.summary-cards {
    display: flex;
    gap: 18px;
    justify-content: center;
    flex-wrap: wrap;
    margin: 20px 0 30px;
}
.summary-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    padding: 18px 22px;
    min-width: 200px;
    text-align: center;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.summary-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}
.summary-card h5 {
    color: #800000;
    font-weight: 600;
    margin-bottom: 6px;
}
.summary-card p {
    margin: 0;
    color: #444;
    font-size: 15px;
}
.profile-wrap {
    display: flex;
    justify-content: center;
    padding-bottom: 60px;
}
.profile-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    overflow: hidden;
    width: 92%;
    max-width: 980px;
    display: flex;
    transition: transform 0.25s ease;
}
.profile-card:hover {
    transform: translateY(-4px);
}
.profile-card .left {
    text-align: center;
    padding: 28px;
    border-right: 1px solid #f1f1f1;
    min-width: 220px;
}
.profile-card .left img {
    width: 180px;
    height: 180px;
    object-fit: contain;
    border-radius: 12px;
    background-color: #f8f8f8;
    border-bottom: 4px solid #800000;
    padding: 12px;
}
.profile-card .left h5 {
    color: #800000;
    margin-top: 12px;
    font-weight: 600;
}
.profile-card .right {
    padding: 22px;
    flex-grow: 1;
}
.list-group-item {
    border: none;
    border-bottom: 1px solid #f0f0f0;
    padding: 12px 16px;
    background: #fff;
    font-size: 15px;
    color: #333;
}
.list-group-item:last-child {
    border-bottom: none;
}
.small-muted {
    color: #666;
    font-size: 0.95rem;
}
.btn-dark {
    background-color: #333;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    font-weight: 500;
    transition: all 0.3s ease;
    color: #fff;
}
.btn-dark:hover {
    background-color: #000;
    transform: translateY(-2px);
}
@media (max-width: 768px) {
    .profile-card {
        flex-direction: column;
    }
    .profile-card .left {
        border-right: none;
        border-bottom: 1px solid #f1f1f1;
    }
    .summary-cards {
        gap: 12px;
    }
}
</style>
</head>
<body>

<?php if ($student != 0) { 
    $grade = getGradeById($student['grade'], $conn);
    $section = getSectionById($student['section'], $conn);
?>
<div class="dashboard-header">
    <h2>Student Overview: <?=$student['fname']?> </h2>
    <p class="small-muted">Detailed student information</p>
</div>

<div class="summary-cards">
    <div class="summary-card">
        <h5>Grade</h5>
        <p><?=$grade['grade_code'].' - '.$grade['grade']?></p>
    </div>
    <div class="summary-card">
        <h5>Section</h5>
        <p><?=$section['section']?></p>
    </div>
    <div class="summary-card">
        <h5>Email</h5>
        <p><?=$student['email_address']?></p>
    </div>
</div>

<div class="profile-wrap">
    <div class="profile-card">
        <div class="left">
            <img src="../img/student-<?=$student['gender']?>.png" alt="Student">
            <h5>@<?=$student['username']?></h5>
        </div>
        <div class="right">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>First Name:</strong> <?=$student['fname']?></li>
                <li class="list-group-item"><strong>Last Name:</strong> <?=$student['lname']?></li>
                <li class="list-group-item"><strong>Username:</strong> <?=$student['username']?></li>
                <li class="list-group-item"><strong>Address:</strong> <?=$student['address']?></li>
                <li class="list-group-item"><strong>Date of Birth:</strong> <?=$student['date_of_birth']?></li>
                <li class="list-group-item"><strong>Email:</strong> <?=$student['email_address']?></li>
                <li class="list-group-item"><strong>Gender:</strong> <?=$student['gender']?></li>
                <li class="list-group-item"><strong>Date Joined:</strong> <?=$student['date_of_joined']?></li>
                <li class="list-group-item"><strong>Grade:</strong> <?=$grade['grade_code'].' - '.$grade['grade']?></li>
                <li class="list-group-item"><strong>Section:</strong> <?=$section['section']?></li>
                <li class="list-group-item"><strong>Parent First Name:</strong> <?=$student['parent_fname']?></li>
                <li class="list-group-item"><strong>Parent Last Name:</strong> <?=$student['parent_lname']?></li>
                <li class="list-group-item"><strong>Parent Phone Number:</strong> <?=$student['parent_phone_number']?></li>
            </ul>
               <div class="d-flex justify-content-end mt-3">
        <a href="student.php" class="btn btn-dark">
            <i class="fa fa-arrow-left me-2"></i> Go Back
        </a>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
