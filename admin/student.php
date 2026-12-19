<?php 
session_start();
if (isset($_SESSION['admin_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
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
  <title>Admin - Students</title>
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

    .btn-warning {
      background-color: #007bff;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      font-weight: 500;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-warning:hover {
      background-color: #0066d6;
    }

    .btn-danger {
      background-color: #ff4d4d;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      font-weight: 500;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-danger:hover {
      background-color: #e63b3b;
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
      background-color: #007bff;
      border: none;
      border-radius: 0 8px 8px 0 !important;
      transition: all 0.3s ease;
    }

    .input-group .btn-primary:hover {
      background-color: #005ecb;
    }

    .alert {
      border-radius: 8px;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    @media (max-width: 768px) {
      .table-container { padding: 20px; }
      .n-table th, .n-table td { font-size: 14px; padding: 10px; }
    }

    /* Pin the Action column to the far right and center its buttons */
.n-table th:last-child,
.n-table td:last-child {
    text-align: center;   /* center buttons inside the column */
    width: 1%;            /* shrink column width to fit buttons */
    white-space: nowrap;  /* prevent wrapping of buttons */
}

/* Responsive adjustments for mobile */
@media (max-width: 768px) {
    .table-container { padding: 20px; }
    .n-table th, .n-table td { font-size: 14px; padding: 10px; }
    .n-table th:last-child,
    .n-table td:last-child {
        text-align: center; /* keep buttons centered on mobile */
    }
}
   h3 {
      font-weight: 600;
      color: #333;
      margin-bottom: 25px;
    }

  </style>
</head>

<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Manage Student</h3>
      <a href="student-add.php" class="btn btn-dark">
        <i class="fa fa-plus"></i> Add New Student
      </a>
    </div>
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
              <th>Action</th>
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
                <td>
                  <a href="student-edit.php?student_id=<?=$student['student_id']?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="student-delete.php?student_id=<?=$student['student_id']?>" class="btn btn-danger btn-sm">Delete</a>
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

  }else {
    header("Location: ../login.php");
    exit;
  }  
}else {
	header("Location: ../login.php");
	exit;
} 

?>