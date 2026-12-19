<?php 
session_start();
if (isset($_SESSION['teacher_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Teacher') {
       include "../DB_connection.php";
       include "data/class.php";
       include "data/grade.php";
       include "data/section.php";
       include "data/teacher.php";
       
       $teacher_id = $_SESSION['teacher_id'];
       $teacher = getTeacherById($teacher_id, $conn);
       $classes = getAllClasses($conn);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - Classes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="../data_logo-removebg-preview.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <link rel="stylesheet" href="../css/style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        body {
            background-color: #f8f9fb;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        h3 {
            color: #800000;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            background: #fff;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .table-container {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .table-container:hover {
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
        }

        table {
            background-color: #ffffff;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            width: 100%;
            transition: all 0.3s ease;
        }

        thead th {
            background-color: #800000 !important;
            color: white !important;
            text-align: center;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        tbody td, tbody th {
            background-color: #ffffff !important;
            text-align: center;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        tbody tr:hover td {
            background-color: #f7f7f7 !important;
            transform: scale(1.01);
        }

        .table-bordered td, 
        .table-bordered th {
            border: 1px solid #dee2e6;
        }

        .btn-maroon {
            background-color: #800000;
            color: white;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 16px;
        }

        .btn-maroon:hover {
            background-color: #a00000;
            color: #fff;
            box-shadow: 0 3px 8px rgba(128,0,0,0.3);
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 15px;
            background-color: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.5s ease forwards;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>

    <div class="container py-5 fade-in">
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">My Classes</h3>
                <a href="index.php" class="btn btn-maroon">
                    <i class="fa fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <div class="table-container">
                <?php if ($classes != 0) { ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Class</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i = 0; 
                                foreach ($classes as $class ) { 
                                    $classesx = str_split(trim($teacher['class']));
                                    $grade  = getGradeById($class['grade'], $conn);
                                    $section = getSectionById($class['section'], $conn);
                                    $c = $grade['grade_code'].'-'.$grade['grade'].$section['section'];

                                    foreach ($classesx as $class_id) {
                                        if ($class_id == $class['class_id']) {  
                                            $i++; ?>
                                            <tr>
                                                <th scope="row"><?=$i?></th>
                                                <td><?=$c?></td>
                                            </tr>
                                        <?php }
                                    }
                                } 
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?>
                    <div class="alert alert-info text-center mt-3" role="alert">
                        Empty!
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
             $("#navLinks li:nth-child(2) a").addClass('active');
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
