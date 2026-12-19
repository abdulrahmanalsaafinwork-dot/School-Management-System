<?php

session_start();
if (isset($_SESSION['teacher_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Teacher') {
        include "../DB_connection.php";
        include "data/student.php";
        include "data/grade.php";
        include "data/class.php";
        include "data/section.php";
        include "data/setting.php";
        include "data/subject.php";
        include "data/teacher.php";
        include "data/student_score.php";

        if (!isset($_GET['student_id'])) {
            header("Location: students.php");
            exit;
        }

        $student_id = $_GET['student_id'];
        $student = getStudentById($student_id, $conn);
        $setting = getSetting($conn);

        $subjects = [];
        if ($student != 0) {
            $subjects = getSubjectByGrade($student['grade'], $conn);
        }

        $teacher_id = $_SESSION['teacher_id'];
        $teacher = getTeacherById($teacher_id, $conn);

        $teacher_subjects = [];
        if (!empty(trim($teacher['subjects']))) {
            $teacher_subjects = explode(",", trim($teacher['subjects']));
        }

        $ssubject_id = 0;
        $student_score = 0;
        if (isset($_POST['ssubject_id'])) {
            $ssubject_id = $_POST['ssubject_id'];
            $student_score = getScoreById(
                $student_id, 
                $teacher_id, 
                $ssubject_id, 
                $setting['current_semester'], 
                $setting['current_year'], 
                $conn
            ); 
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Grades</title>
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
        margin-bottom: 60px;
    }
    .content-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 30px;
    }
    .btn-maroon {
        background-color: #800000;
        color: white;
        
    }
    .btn-maroon:hover {
        background-color: #600000;
        color: white;
    }
    thead {
        background-color: #800000;
        color: white;
    }
    .score-table input {
        width: 100%;
        text-align: center;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    
</style>
</head>
<body>
<?php include "inc/navbar.php"; ?>

<div class="container">
    <div class="content-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>
                <?= htmlspecialchars($student['fname'].' '.$student['lname']) ?> 
                - <?= htmlspecialchars(getGradeById($student['grade'],$conn)['grade_code'].'-'.getGradeById($student['grade'],$conn)['grade']) ?>
                <?= htmlspecialchars(getSectionById($student['section'],$conn)['section']) ?>
            </h3>
        </div>

        <ul class="list-group mb-4">
            <li class="list-group-item"><b>ID:</b> <?= $student['student_id'] ?></li>
            <li class="list-group-item"><b>First Name:</b> <?= $student['fname'] ?></li>
            <li class="list-group-item"><b>Last Name:</b> <?= $student['lname'] ?></li>
            <li class="list-group-item"><b>Grade:</b> <?= getGradeById($student['grade'],$conn)['grade_code'].'-'.getGradeById($student['grade'],$conn)['grade'] ?></li>
            <li class="list-group-item"><b>Section:</b> <?= getSectionById($student['section'],$conn)['section'] ?></li>
            <li class="list-group-item text-center"><b>Year:</b> <?= $setting['current_year'] ?> &nbsp;&nbsp; <b>Semester:</b> <?= $setting['current_semester'] ?></li>
        </ul>

        <?php if(empty($subjects)) { ?>
            <div class="alert alert-warning text-center">No subjects assigned for this grade yet.</div>
        <?php } else { ?>
            <form method="post" class="mb-3">
                <label class="form-label">Subject / Course</label>
                <select class="form-control" name="ssubject_id" required>
                    <?php foreach($subjects as $subject) { ?>
                        <option value="<?= $subject['subject_id'] ?>" <?= $ssubject_id == $subject['subject_id'] ? 'selected' : '' ?>>
                            <?= $subject['subject_code'].' - '.$subject['subject'] ?>
                        </option>
                    <?php } ?>
                </select>
                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-maroon">Select</button>
                </div>
            </form>

            <?php if($ssubject_id != 0) { 
                $scores = [];
                if($student_score != 0 && !empty(trim($student_score['results']))) {
                    $scores = explode(',', trim($student_score['results']));
                }
            ?>
            <form method="post" action="req/save-score.php">
                <div class="table-responsive">
                    <table class="table table-bordered score-table text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Score</th>
                                <th>Out of</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 0;
                            foreach($scores as $score) {
                                $parts = explode(' ', trim($score));
                                $counter++;
                                ?>
                                <tr>
                                    <td><?= $counter ?></td>
                                    <td><input type="number" name="score-<?= $counter ?>" value="<?= $parts[0] ?>" min="0" max="100"></td>
                                    <td><input type="number" name="aoutof-<?= $counter ?>" value="<?= $parts[1] ?>" min="0" max="100"></td>
                                </tr>
                            <?php }
                            for($i = $counter+1; $i <= 5; $i++) { ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><input type="number" name="score-<?= $i ?>" placeholder="Score" min="0" max="100"></td>
                                    <td><input type="number" name="aoutof-<?= $i ?>" placeholder="Out of" min="0" max="100"></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <input type="hidden" name="student_id" value="<?= $student_id ?>">
                <input type="hidden" name="subject_id" value="<?= $ssubject_id ?>">
                <input type="hidden" name="current_semester" value="<?= $setting['current_semester'] ?>">
                <input type="hidden" name="current_year" value="<?= $setting['current_year'] ?>">
                <?php if($student_score != 0) { ?>
                    <input type="hidden" name="student_score_id" value="<?= $student_score['id'] ?>">
                <?php } ?>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-maroon">Save</button>
                </div>
            </form>
            <?php } ?>
        <?php } ?>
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

<?php 
    } else {
        header("Location: ../login.php");
        exit;
    }
} else {
    header("Location: ../login.php");
    exit;
}
?>