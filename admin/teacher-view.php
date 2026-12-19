<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

  if ($_SESSION['role'] == 'Admin') {
    include "../DB_connection.php";
    include "data/teacher.php";
    include "data/subject.php";
    include "data/grade.php";
    include "data/section.php";
    include "data/class.php";

    if (isset($_GET['teacher_id'])) {
      $teacher_id = $_GET['teacher_id'];
      $teacher = getTeacherById($teacher_id, $conn);    
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Teacher Details</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
    }

    .container {
      margin-top: 30px !important;
    }

    .card {
      background-color: #fff;
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      max-width: 600px;
      margin: 0 auto;
      padding: 30px;
    }

    .card img {
      display: block;
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin: 10px auto 25px;
    }

    .card h5 {
      text-align: center;
      color: #333;
      font-size: 1.3rem;
      margin-bottom: 25px;
    }

    .info-item {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
      line-height: 1.5;
    }

    .info-item:last-child {
      border-bottom: none;
    }

    .info-item strong {
      color: #000;
      font-weight: 600;
      display: inline-block;
      width: 160px;
    }

    .info-item span {
      color: #444;
    }

    .btn-back {
      display: block;
      width: fit-content;
      margin: 30px auto 0;
      background-color: #000;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px 22px;
      transition: 0.3s;
      text-decoration: none;
      font-weight: 500;
    }

    .btn-back:hover {
      background-color: #333;
      color: #fff;
    }

    @media (max-width: 768px) {
      .card {
        padding: 20px;
        max-width: 90%;
      }

      .info-item strong {
        width: 130px;
      }
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    <?php if ($teacher != 0) { ?>
      <div class="card">
        <img src="../img/teacher-<?= $teacher['gender'] ?>.png" alt="Teacher Photo">
        <h5>@<?= $teacher['username'] ?></h5>

        <div class="info-item"><strong>First Name:</strong> <span><?= $teacher['fname'] ?></span></div>
        <div class="info-item"><strong>Last Name:</strong> <span><?= $teacher['lname'] ?></span></div>
        <div class="info-item"><strong>Username:</strong> <span><?= $teacher['username'] ?></span></div>
        <div class="info-item"><strong>Employee Number:</strong> <span><?= $teacher['employee_number'] ?></span></div>
        <div class="info-item"><strong>Address:</strong> <span><?= $teacher['address'] ?></span></div>
        <div class="info-item"><strong>Date of Birth:</strong> <span><?= $teacher['date_of_birth'] ?></span></div>
        <div class="info-item"><strong>Phone Number:</strong> <span><?= $teacher['phone_number'] ?></span></div>
        <div class="info-item"><strong>Qualification:</strong> <span><?= $teacher['qualification'] ?></span></div>
        <div class="info-item"><strong>Email Address:</strong> <span><?= $teacher['email_address'] ?></span></div>
        <div class="info-item"><strong>Gender:</strong> <span><?= $teacher['gender'] ?></span></div>
        <div class="info-item"><strong>Date Joined:</strong> <span><?= $teacher['date_of_joined'] ?></span></div>

        <div class="info-item">
          <strong>Subjects:</strong>
          <span>
          <?php 
            $s = '';
            $subjects = str_split(trim($teacher['subjects']));
            foreach ($subjects as $subject) {
              $s_temp = getSubjectById($subject, $conn);
              if ($s_temp != 0) $s .= $s_temp['subject_code'] . ', ';
            }
            echo rtrim($s, ', ');
          ?>
          </span>
        </div>

        <div class="info-item">
          <strong>Classes:</strong>
          <span>
          <?php 
            $c = '';
            $classes = str_split(trim($teacher['class']));
            foreach ($classes as $class_id) {
              $class = getClassById($class_id, $conn);
              $c_temp = getGradeById($class['grade'], $conn);
              $section = getSectionById($class['section'], $conn);
              if ($c_temp != 0) 
                $c .= $c_temp['grade_code'].'-'.$c_temp['grade'].$section['section'].', ';
            }
            echo rtrim($c, ', ');
          ?>
          </span>
        </div>

        <a href="teacher.php" class="btn-back"><i class="fa fa-arrow-left"></i> Go Back</a>
      </div>
    <?php } else { ?>
      <div class="alert alert-info mt-5 text-center" role="alert">
        Teacher not found. <br>
        <a href="teacher.php" class="btn btn-dark mt-3">Go Back</a>
      </div>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(2) a").addClass('active');
    });
  </script>
</body>
</html>
<?php 
    } else {
      header("Location: teacher.php");
      exit;
    }
  } else {
    header("Location: ../login.php");
    exit;
  } 
} else {
  header("Location: ../login.php");
  exit;
} 
?>
