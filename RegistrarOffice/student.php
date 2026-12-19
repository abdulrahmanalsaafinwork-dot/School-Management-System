<?php
session_start();
if (isset($_SESSION['r_user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Registrar Office') {
        include "../DB_connection.php";
        include "data/student.php";
        include "data/grade.php";
        $students = getAllStudents($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Office - Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background: #f5f6fa;
      min-height: 100vh;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }

    .table-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      padding: 30px;
      margin-top: 60px;
    }

    .n-table {
      border-collapse: separate;
      border-spacing: 0;
      width: 100%;
      border-radius: 12px;
      overflow: hidden;
    }

    .n-table thead th {
      background: #f0f2f5;
      color: #333;
      font-weight: 600;
      text-transform: uppercase;
      padding: 14px;
      border-bottom: 2px solid #e5e7eb;
    }

    .n-table tbody tr {
      transition: all 0.2s ease-in-out;
      border-bottom: 1px solid #eee;
    }

    .n-table tbody tr:nth-child(even) {
      background-color: #fafafa;
    }

    .n-table tbody tr:hover {
      background-color: #f3f9ff;
      transform: scale(1.01);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .n-table td, .n-table th {
      padding: 14px 16px;
      vertical-align: middle;
    }

    .btn-dark {
      background-color: #333;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-dark:hover {
      background-color: #000;
      transform: translateY(-2px);
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      color: #fff;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #005ecb;
    }

    .alert {
      border-radius: 8px;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .input-group input {
      border-radius: 8px 0 0 8px !important;
      border: 1px solid #ddd;
      background-color: #fff;
    }

    .input-group input:focus {
      border-color: #007bff;
      box-shadow: none;
    }

    .input-group .btn-primary {
      border-radius: 0 8px 8px 0 !important;
    }

    @media (max-width: 768px) {
      .table-container { padding: 20px; }
      .n-table th, .n-table td { font-size: 14px; padding: 10px; }
    }
  </style>
</head>

<body>

  <div class="container table-container">
    <a href="student-add.php" class="btn btn-dark mb-3">
      <i class="fa fa-plus"></i> Add New Student
    </a>

        <a href="index.php" class="btn btn-dark mb-3 ms-2">
      <i class="fa fa-arrow-left"></i> Go Back
    </a>

    <form action="student-search.php" method="get">
      <div class="input-group mb-4">
        <input type="text" class="form-control" name="searchKey" placeholder="Search...">
        <button class="btn btn-primary">
          <i class="fa fa-search"></i>
        </button>
      </div>
    </form>

    <?php if (isset($_GET['error'])) { ?>
      <div class="alert alert-danger" role="alert">
        <?=$_GET['error']?>
      </div>
    <?php } ?>

    <?php if (isset($_GET['success'])) { ?>
      <div class="alert alert-info" role="alert">
        <?=$_GET['success']?>
      </div>
    <?php } ?>

    <?php if (!empty($students) && count($students) > 0) { ?>
      <div class="table-responsive">
        <table class="table n-table align-middle">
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
            <?php $i = 0; foreach ($students as $student) { $i++; ?>
              <tr>
                <td><?=$i?></td>
                <td><?=$student['student_id']?></td>
                <td>
                  <a href="student-view.php?student_id=<?=$student['student_id']?>" 
                     style="color:#007bff; text-decoration:none;"><?=$student['fname']?></a>
                </td>
                <td><?=$student['lname']?></td>
                <td><?=$student['username']?></td>
                <td>
                  <?php 
                    $grade = $student['grade'];
                    $g_temp = getGradeById($grade, $conn);
                    if ($g_temp != 0) {
                      echo $g_temp['grade_code'].'-'.$g_temp['grade'];
                    } else {
                      echo "—";
                    }
                  ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } else { ?>
      <div class="alert alert-info mt-4 text-center" role="alert">
        No students found in the database.
      </div>
    <?php } ?>
  </div>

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
