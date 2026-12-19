<?php 
session_start();
if (isset($_SESSION['teacher_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Teacher') {
       include "../DB_connection.php";
       include "data/teacher.php";
       include "data/subject.php";
       include "data/grade.php";
       include "data/section.php";
       include "data/class.php";

       $teacher_id = $_SESSION['teacher_id'];
       $teacher = getTeacherById($teacher_id, $conn);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Teacher - Home</title>
  <link rel="icon" href="../data_logo-removebg-preview.png">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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
      transition: transform 0.25s ease;
    }

    .profile-card:hover {
      transform: translateY(-4px);
    }

    .profile-card .left {
      text-align: center;
      padding: 28px;
      border-right: 1px solid #f1f1f1;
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

    .items-list {
      word-break: break-word;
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
  <?php 
      include "inc/navbar.php";

      if ($teacher != 0) {
        // prepare counts and readable lists using the same logic you used
        $subjects_list = '';
        $subjects_arr = str_split(trim($teacher['subjects']));
        foreach ($subjects_arr as $sub_id) {
          $s_temp = getSubjectById($sub_id, $conn);
          if ($s_temp != 0) $subjects_list .= $s_temp['subject_code'] . ', ';
        }
        $subjects_count = count($subjects_arr);

        $classes_list = '';
        $classes_arr = str_split(trim($teacher['class']));
        foreach ($classes_arr as $class_id) {
          $class = getClassById($class_id, $conn);
          if ($class != 0) {
            $c_temp = getGradeById($class['grade'], $conn);
            $section = getSectionById($class['section'], $conn);
            if ($c_temp != 0) {
              $classes_list .= $c_temp['grade_code'].'-'.$c_temp['grade'].$section['section'].', ';
            }
          }
        }
        $classes_count = count($classes_arr);
  ?>
  <div class="dashboard-header">
    <h2>Welcome, <?=$teacher['fname']?> 👋</h2>
    <p class="small-muted">This is your teaching dashboard overview</p>
  </div>

  <div class="summary-cards">
    <div class="summary-card">
      <h5>Employee No.</h5>
      <p class="items-list"><?=$teacher['employee_number']?></p>
    </div>

    <div class="summary-card">
      <h5>Subjects</h5>
      <p class="items-list"><?=$subjects_count?> subject(s)</p>
    </div>

    <div class="summary-card">
      <h5>Classes</h5>
      <p class="items-list"><?=$classes_count?> class(es)</p>
    </div>
  </div>

  <div class="profile-wrap">
    <div class="profile-card d-flex">
      <div class="left">
        <img src="../img/teacher-<?=$teacher['gender']?>.png" alt="Teacher">
        <h5>@<?=$teacher['username']?></h5>
        <p class="small-muted"><?=$teacher['qualification']?></p>
      </div>

      <div class="right w-100">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><strong>Employee number:</strong> <?=$teacher['employee_number']?></li>
          <li class="list-group-item"><strong>Address:</strong> <?=$teacher['address']?></li>
          <li class="list-group-item"><strong>Date of birth:</strong> <?=$teacher['date_of_birth']?></li>
          <li class="list-group-item"><strong>Phone number:</strong> <?=$teacher['phone_number']?></li>
          <li class="list-group-item"><strong>Qualification:</strong> <?=$teacher['qualification']?></li>
          <li class="list-group-item"><strong>Email address:</strong> <?=$teacher['email_address']?></li>
          <li class="list-group-item"><strong>Gender:</strong> <?=$teacher['gender']?></li>
          <li class="list-group-item"><strong>Date joined:</strong> <?=$teacher['date_of_joined']?></li>

          <li class="list-group-item">
            <strong>Subject(s):</strong>
            <div class="items-list small-muted mt-1">
              <?php 
                // reuse original logic to list subject codes
                echo $subjects_list ? rtrim($subjects_list, ', ') : 'N/A';
              ?>
            </div>
          </li>

          <li class="list-group-item">
            <strong>Class(es):</strong>
            <div class="items-list small-muted mt-1">
              <?php 
                // reuse original logic to list classes
                echo $classes_list ? rtrim($classes_list, ', ') : 'N/A';
              ?>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <?php 
      } else {
        header("Location: logout.php?error=An error occurred");
        exit;
      }
  ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(1) a").addClass('active');
    });
  </script>
</body>
</html>
<?php 

  }else {
    header("Location: ../login.php");
    exit;
  } 
}else {
  header("Location: ../login.php");
  exit;
} 

?>
