<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
        include "../DB_connection.php";
        include "data/student.php";
        include "data/subject.php";
        include "data/grade.php";
        include "data/section.php";

        if(isset($_GET['student_id'])){
            $student_id = $_GET['student_id'];
            $student = getStudentById($student_id, $conn);    
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #f8f9fa;
      min-height: 100vh;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }

    .student-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      transition: transform 0.2s ease;
      width: 100%;
      max-width: 480px;
      margin: 60px auto;
      padding: 20px 25px 30px;
    }

    .student-card:hover {
      transform: translateY(-5px);
    }

    .student-img {
      width: 100%;
      height: 230px;
      object-fit: contain;
      background: #f1f1f1;
      border-radius: 15px;
      margin-bottom: 20px;
    }

    .student-username {
      font-size: 1.3rem;
      font-weight: 600;
      text-align: center;
      color: #222;
      margin-bottom: 15px;
    }

    .student-details {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .student-details li {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
      font-size: 15px;
      color: #333;
      line-height: 1.6;
    }

    .student-details li:last-child {
      border-bottom: none;
    }

    .student-details strong {
      color: #000;
    }

    hr {
      border: none;
      border-top: 1px solid #ddd;
      margin: 15px 0;
    }

    .card-footer {
      background: transparent;
      border-top: none;
      text-align: center;
      padding-top: 20px;
    }

    .btn-back {
      display: inline-block;
      background: #000;
      color: white;
      text-decoration: none;
      padding: 10px 22px;
      border-radius: 10px;
      transition: background 0.3s ease;
    }

    .btn-back:hover {
      background: #333;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>
  
  <?php if ($student != 0) { ?>
  <div class="container">
    <div class="student-card">
      <img src="../img/student-<?=$student['gender']?>.png" alt="Student Image" class="student-img">

      <div class="student-username">@<?=$student['username']?></div>

      <ul class="student-details">
        <li><strong>First Name:</strong> <?=$student['fname']?></li>
        <li><strong>Last Name:</strong> <?=$student['lname']?></li>
        <li><strong>Username:</strong> <?=$student['username']?></li>
        <li><strong>Address:</strong> <?=$student['address']?></li>
        <li><strong>Date of Birth:</strong> <?=$student['date_of_birth']?></li>
        <li><strong>Email:</strong> <?=$student['email_address']?></li>
        <li><strong>Gender:</strong> <?=$student['gender']?></li>
        <li><strong>Date Joined:</strong> <?=$student['date_of_joined']?></li>
        <li><strong>Grade:</strong>
          <?php 
            $grade = $student['grade'];
            $g = getGradeById($grade, $conn);
            echo $g['grade_code'].' - '.$g['grade'];
          ?>
        </li>
        <li><strong>Section:</strong>
          <?php 
            $section = $student['section'];
            $s = getSectionById($section, $conn);
            echo $s['section'];
          ?>
        </li>
        <hr>
        <li><strong>Parent First Name:</strong> <?=$student['parent_fname']?></li>
        <li><strong>Parent Last Name:</strong> <?=$student['parent_lname']?></li>
        <li><strong>Parent Phone:</strong> <?=$student['parent_phone_number']?></li>
      </ul>

      <div class="card-footer">
        <a href="student.php" class="btn-back"><i class="fa fa-arrow-left"></i> Go Back</a>
      </div>
    </div>
  </div>

  <?php } else { 
    header("Location: teacher.php");
    exit;
  } ?>
  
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
        header("Location: student.php");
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
