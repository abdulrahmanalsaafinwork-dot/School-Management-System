<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
        if (isset($_GET['searchKey'])) {

            $search_key = $_GET['searchKey'];
            include "../DB_connection.php";
            include "data/student.php";
            include "data/grade.php";
            $students = searchStudents($search_key, $conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Search Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #f8f9fc;
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      color: #333;
    }

    .container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0px 3px 10px rgba(0,0,0,0.05);
      padding: 40px;
      margin-top: 40px;
    }

    .btn-dark {
      background-color: #000;
      border: none;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      border-radius: 10px;
      padding: 10px 18px;
    }
    .btn-dark:hover {
      background-color: #333;
      transform: translateY(-2px);
    }

    .n-table {
      background-color: #fff;
      border-radius: 10px;
      padding: 15px;
    }

    table {
      border-collapse: separate;
      border-spacing: 0 10px;
      width: 100%;
    }

    thead th {
      background-color: #f1f3f6;
      color: #333;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 14px;
      border: none;
      padding: 12px;
    }

    tbody tr {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      transition: all 0.2s ease-in-out;
    }

    tbody tr:hover {
      background-color: #f9fafc;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      transform: translateY(-2px);
    }

    td {
      vertical-align: middle;
      border: none;
      padding: 14px 12px;
    }

    th:first-child,
    td:first-child {
      border-top-left-radius: 10px;
      border-bottom-left-radius: 10px;
    }

    th:last-child,
    td:last-child {
      border-top-right-radius: 10px;
      border-bottom-right-radius: 10px;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
      font-weight: 500;
      padding: 5px 14px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #0069d9;
      transform: translateY(-2px);
    }

    .btn-danger {
      background-color: #dc3545;
      border: none;
      font-weight: 500;
      padding: 5px 14px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    .btn-danger:hover {
      background-color: #c82333;
      transform: translateY(-2px);
    }

    .input-group .form-control {
      border-radius: 10px 0 0 10px;
      border: 1px solid #ddd;
      box-shadow: none;
    }
    .input-group .btn {
      border-radius: 0 10px 10px 0;
    }

    a {
      text-decoration: none;
      color: #007bff;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }

  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    <a href="student-add.php" class="btn btn-dark mb-3">
      <i class="fa fa-plus"></i> Add New Student
    </a>

    <form action="student-search.php" class="n-table" method="get">
      <div class="input-group mb-4">
        <input type="text" class="form-control" name="searchKey" placeholder="Search students..." value="<?=htmlspecialchars($search_key)?>">
        <button class="btn btn-primary">
          <i class="fa fa-search"></i>
        </button>
      </div>
    </form>

    <?php if ($students != 0) { ?>
      <div class="table-responsive">
        <table class="table align-middle">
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
                  <a href="student-view.php?student_id=<?=$student['student_id']?>"><?=$student['fname']?></a>
                </td>
                <td><?=$student['lname']?></td>
                <td><?=$student['username']?></td>
                <td>
                  <?php 
                    $grade = $student['grade'];
                    $g_temp = getGradeById($grade, $conn);
                    if ($g_temp != 0) {
                      echo $g_temp['grade_code'].'-'.$g_temp['grade'];
                    }
                  ?>
                </td>
                <td>
                  <a href="student-edit.php?student_id=<?=$student['student_id']?>" class="btn btn-primary">Edit</a>
                  <a href="student-delete.php?student_id=<?=$student['student_id']?>" class="btn btn-danger">Delete</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } else { ?>
      <div class="alert alert-info mt-4" role="alert">
        No Results Found
        <a href="student.php" class="btn btn-dark ms-2">Go Back</a>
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
