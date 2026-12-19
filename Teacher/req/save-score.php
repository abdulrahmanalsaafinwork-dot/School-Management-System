<?php
session_start();
if (isset($_SESSION['teacher_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Teacher') {
        include "../../DB_connection.php";

        if (isset($_POST['student_id'], $_POST['subject_id'], $_POST['current_semester'], $_POST['current_year'])) {
            $student_id = $_POST['student_id'];
            $subject_id = $_POST['subject_id'];
            $semester   = $_POST['current_semester'];
            $year       = $_POST['current_year'];
            $teacher_id = $_SESSION['teacher_id'];

            $results = [];
            for ($i = 1; $i <= 5; $i++) {
                $score   = trim($_POST["score-$i"] ?? "");
                $aoutof  = trim($_POST["aoutof-$i"] ?? "");

                if ($score !== "" && $aoutof !== "") {
                    $results[] = $score . " " . $aoutof;
                }
            }

            $results_str = implode(",", $results);

            if (!empty($_POST['student_score_id'])) {
                // Update existing score
                $id = $_POST['student_score_id'];
                $sql = "UPDATE student_score 
                        SET results=? 
                        WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$results_str, $id]);
            } else {
                // Insert new score
                $sql = "INSERT INTO student_score (student_id, teacher_id, subject_id, semester, year, results) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$student_id, $teacher_id, $subject_id, $semester, $year, $results_str]);
            }

            header("Location: ../student-grade.php?student_id=$student_id&success=Score saved successfully");
            exit;
        }
    }
}
header("Location: ../students.php?error=Invalid request");
exit;
?>
