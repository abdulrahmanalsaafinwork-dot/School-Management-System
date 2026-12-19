<?php 
session_start();
if (isset($_SESSION['admin_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
       include '../DB_connection.php';
       include 'data/grade.php';
       include 'data/section.php';
       $grades = getAllGrades($conn);
       $sections = getAllSections($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Class</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #fdfdfd;
      min-height: 100vh;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }

    h3 {
      color: #800000;
      font-weight: 600;
    }

    .btn-primary {
      background-color: #800000 !important;
      border-color: #800000 !important;
    }

    .btn-primary:hover {
      background-color: #a00000 !important;
      border-color: #a00000 !important;
    }

    .btn-dark {
      background-color: #333 !important;
      border-color: #4b0000 !important;
    }

    .form-w {
      max-width: 500px;
      margin: auto;
      border-radius: 15px;
      background-color: #f8f8f8;
      border: 1px solid #ddd;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    label.form-label {
      font-weight: 500;
      color: #333;
    }

    select.form-control,
    input.form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      transition: all 0.2s ease;
      background-color: #fff;
    }

    select.form-control:focus,
    input.form-control:focus {
      border-color: #800000;
      box-shadow: 0 0 5px rgba(128,0,0,0.3);
    }

    .alert {
      border-radius: 10px;
    }

    .container a.btn-dark {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container mt-5">
    <?php if ($sections == 0 || $grades == 0) { ?>
      <div class="alert alert-info text-center" role="alert">
        ⚠️ Please create both <strong>Grades</strong> and <strong>Sections</strong> first.
      </div>
      <div class="text-center">
        <a href="class.php" class="btn btn-dark">Go Back</a>
      </div>
    <?php } else { ?>
      <a href="class.php" class="btn btn-dark"><i class="fa fa-arrow-left"></i> Go Back</a>

      <form method="post" class="shadow p-4 mt-4 form-w" action="req/class-add.php">
        <h3 class="text-center mb-3">Add New Class</h3>
        <hr>

        <?php if (isset($_GET['error'])) { ?>
          <div class="alert alert-danger text-center" role="alert">
            <?=$_GET['error']?>
          </div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
          <div class="alert alert-success text-center" role="alert">
            <?=$_GET['success']?>
          </div>
        <?php } ?>

        <div class="mb-3">
          <label class="form-label">Grade</label>
          <select name="grade" class="form-control" required>
            <?php foreach ($grades as $grade) { ?>
              <option value="<?=$grade['grade_id']?>">
                <?=$grade['grade_code'].' - '.$grade['grade']?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Section</label>
          <select name="section" class="form-control" required>
            <?php foreach ($sections as $section) { ?>
              <option value="<?=$section['section_id']?>">
                <?=$section['section']?>
              </option>
            <?php } ?>
          </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3"> Create Class
        </button>
      </form>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(6) a").addClass('active');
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
