<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
        $grade_code = '';
        $grade = '';

        if (isset($_GET['grade_code'])) $grade_code = $_GET['grade_code'];
        if (isset($_GET['grade'])) $grade = $_GET['grade'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  	<link rel="stylesheet" href="../css/style.css">
  <title>Admin - Add Grade</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #f8f9fb;
    }

    .form-container {
      background: #ffffff;
      border-radius: 12px;
      padding: 40px;
      max-width: 600px;
      margin: 60px auto;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .form-container:hover {
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .form-container h3 {
      font-weight: 600;
      color: #800000;
      text-align: center;
      margin-bottom: 20px;
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .btn-dark, .btn-primary {
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 500;
    }

    .btn-primary {
      background: linear-gradient(145deg, #800000, #a00000);
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(145deg, #a00000, #800000);
      box-shadow: 0 4px 12px rgba(128, 0, 0, 0.3);
    }

    .alert {
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container mt-4">
    <a href="grade.php" class="btn btn-dark mb-4">
      <i class="fa fa-arrow-left me-2"></i> Go Back
    </a>

    <div class="form-container fade-in">
      <h3>Add New Grade</h3>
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

      <form method="post" action="req/grade-add.php">
        <div class="mb-3">
          <label class="form-label">Grade Code</label>
          <input type="text" 
                 class="form-control"
                 name="grade_code"
                 value="<?= $grade_code ?>"
                 placeholder="Enter grade code (e.g. G10)">
        </div>

        <div class="mb-3">
          <label class="form-label">Grade</label>
          <input type="text" 
                 class="form-control"
                 name="grade"
                 value="<?= $grade ?>"
                 placeholder="Enter grade name (e.g. Grade 10)">
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-4">Create Grade
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
  <script>
      $(document).ready(function(){
          $("#navLinks li:nth-child(4) a").addClass('active');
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
