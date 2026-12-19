<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
        include '../DB_connection.php';
        include 'data/grade.php';
        $grades = getAllGrades($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Course</title>
  <link rel="icon" href="../data_logo-removebg-preview.png">
  	<link rel="stylesheet" href="../css/style.css">
  
  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Poppins font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fb;
      font-family: 'Poppins', sans-serif;
      color: #333;
      min-height: 100vh;
    }

    .btn-primary {
      background-color: #800000;
      border: none;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #a00000;
    }

    .btn-dark {
      background-color: #333;
      border: none;
    }

    .btn-dark:hover {
      background-color: #555;
    }

    .card-custom {
      background-color: #ffffff;
      border: 1px solid #e2e2e2;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      padding: 2rem;
      transition: box-shadow 0.3s ease;
    }

    .card-custom:hover {
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    h3 {
      color: #800000;
      font-weight: 600;
    }

    label {
      font-weight: 500;
      color: #444;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px 12px;
    }

    .form-control:focus {
      border-color: #800000;
      box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.15);
    }

    .alert {
      border-radius: 10px;
    }

  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container my-5">
    <a href="course.php" class="btn btn-dark mb-4">
      <i class="fa fa-arrow-left"></i> Go Back
    </a>

    <?php if ($grades == 0) { ?>
      <div class="alert alert-info" role="alert">
        First create grade.
      </div>
    <?php } else { ?>

      <div class="card-custom mx-auto" style="max-width: 600px;">
        <h3>Add New Course</h3>
        <hr>

        <?php if (isset($_GET['error'])) { ?>
          <div class="alert alert-danger" role="alert">
            <?= $_GET['error'] ?>
          </div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
          <div class="alert alert-success" role="alert">
            <?= $_GET['success'] ?>
          </div>
        <?php } ?>

        <form method="post" action="req/course-add.php">
          <div class="mb-3">
            <label class="form-label">Course Name</label>
            <input type="text" class="form-control" name="course_name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Course Code</label>
            <input type="text" class="form-control" name="course_code" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Grade</label>
            <select name="grade" class="form-control">
              <?php foreach ($grades as $grade) { ?>
                <option value="<?= $grade['grade_id'] ?>">
                  <?= $grade['grade_code'].' - '.$grade['grade'] ?>
                </option> 
              <?php } ?>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-100">Create Course</button>
        </form>
      </div>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(8) a").addClass('active');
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
