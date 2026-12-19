<?php
session_start();
if (isset($_SESSION['teacher_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Teacher') {
       include "../DB_connection.php";
       include "data/class.php";
       include "data/grade.php";
       include "data/section.php";
       include "data/teacher.php";
       include "data/student.php";
       
       $teacher_id = $_SESSION['teacher_id'];
       $teacher = getTeacherById($teacher_id, $conn);
       $classes = getAllClasses($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers - Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="../data_logo-removebg-preview.png">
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
    </style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>

    <div class="container">
        <div class="content-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Class List</h3>
                <a href="index.php" class="btn btn-maroon">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>

            <?php if ($classes != 0) { 
                  // Get all students to check class populations
                  $all_students = getAllStudents($conn);
            ?>
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Grade</th>
                                <th>Section</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 0;
                            foreach ($classes as $class) {
                                // Check if there are students in this class
                                $has_students = false;
                                if ($all_students != 0) {
                                    foreach ($all_students as $student) {
                                        if ($student['grade'] == $class['grade'] && 
                                            $student['section'] == $class['section']) {
                                            $has_students = true;
                                            break;
                                        }
                                    }
                                }

                                if ($has_students) {
                                    $grade = getGradeById($class['grade'], $conn);
                                    $section = getSectionById($class['section'], $conn);
                                    
                                    if ($grade != 0 && $section != 0) {
                                        $i++; ?>
                                        <tr>
                                            <td><?=$i?></td>
                                            <td><?=htmlspecialchars($grade['grade_code'].'-'.$grade['grade'])?></td>
                                            <td><?=htmlspecialchars($section['section'])?></td>
                                            <td>
                                                <a href="students_of_class.php?class_id=<?=urlencode($class['class_id'])?>" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fa fa-users"></i> View Students
                                                </a>
                                            </td>
                                        </tr>
                                    <?php }
                                }
                            }
                            
                            if ($i == 0) { ?>
                                <tr>
                                    <td colspan="4" class="text-center">No classes with students found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-info text-center" role="alert">
                    <i class="fa fa-info-circle"></i> No classes available in the system.
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>    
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