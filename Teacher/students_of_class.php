<?php
session_start();
if (!isset($_SESSION['teacher_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['role'] != 'Teacher') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";
include "data/student.php";
include "data/grade.php";
include "data/class.php";
include "data/section.php";

if (!isset($_GET['class_id'])) {
    header("Location: students.php");
    exit;
}

$class_id = $_GET['class_id'];
$class = getClassById($class_id, $conn);
$students = getAllStudents($conn);

if ($class == 0) {
    header("Location: students.php");
    exit;
}

$matched_students = [];
if ($students != 0 && is_array($students)) {
    foreach ($students as $student) {
        if ((string)$student['grade'] === (string)$class['grade'] && 
            (string)$student['section'] === (string)$class['section']) {
            $matched_students[] = $student;
        }
    }
}

if (count($matched_students) === 0) {
    header("Location: students.php");
    exit;
}

$grade = getGradeById($class['grade'], $conn);
$section = getSectionById($class['section'], $conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students of Class</title>
    <link rel="icon" href="../data_logo-removebg-preview.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            background-color: #f8f9fb;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .content-box {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        thead {
            background-color: #800000;
            color: white;
        }
        .btn-maroon {
            background-color: #800000;
            color: white;
        }
        .btn-maroon:hover {
            background-color: #600000;
            color: white;
        }
        .table td a {
            color: #800000;
            text-decoration: none;
            font-weight: 500;
        }
        .table td a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>

    <div class="container">
        <div class="content-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>
                    <?= htmlspecialchars($grade['grade_code'].'-'.$grade['grade']) ?> 
                    <?= htmlspecialchars($section['section']) ?> Students
                </h3>
                <a href="students.php" class="btn btn-maroon">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 0;
                        foreach ($matched_students as $student) {
                            $i++;
                            $g_temp = getGradeById($student['grade'], $conn);
                            $grade_label = $g_temp != 0 ? htmlspecialchars($g_temp['grade_code'].'-'.$g_temp['grade']) : '';
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= htmlspecialchars($student['student_id']) ?></td>
                            <td>
                                <a href="student-grade.php?student_id=<?=urlencode($student['student_id'])?>">
                                    <?= htmlspecialchars($student['fname']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($student['lname']) ?></td>
                            <td><?= htmlspecialchars($student['username']) ?></td>
                            <td><?= $grade_label ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $("#navLinks li:nth-child(3) a").addClass('active');
        });
    </script>
</body>
</html>
