<?php 
session_start();
if (isset($_SESSION['admin_id']) && 
    isset($_SESSION['role']) &&
    isset($_GET['class_id'])) {

    if ($_SESSION['role'] == 'Admin') {
      
       include "../DB_connection.php";
       include "data/class.php";
       include "data/grade.php";
       include "data/section.php";

       $class = getClassById($_GET['class_id'], $conn);
       $grades = getAllGrades($conn);
       $sections = getAllSections($conn);
       
       if ($class == 0) {
         header("Location: class.php");
         exit;
       }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Edit Class</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #f8f9fb;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .form-container {
      max-width: 650px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    h3 {
      color: #800000;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    h3 i {
      color: #800000;
    }

    .btn-primary {
      background-color: #800000;
      border: none;
    }

    .btn-primary:hover {
      background-color: #5a0000;
    }

    .btn-dark {
      background-color: #333;
      border: none;
    }

    .btn-dark:hover {
      background-color: #000;
    }

    hr {
      border: 1px solid #eee;
    }

    label {
      font-weight: 500;
      color: #444;
    }

    select.form-control, input.form-control {
      border-radius: 10px;
      padding: 10px;
    }

    .alert {
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container mt-5">
    <a href="class.php" class="btn btn-dark mb-4">← Go Back</a>

    <!-- Edit Class Form -->
    <div class="form-container">
      <h3>Edit Class</h3>
      <hr>

      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger"><?= $_GET['error'] ?></div>
      <?php } ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success"><?= $_GET['success'] ?></div>
      <?php } ?>

      <form method="post" action="req/class-edit.php">
        <div class="mb-3">
          <label>Grade</label>
          <select name="grade" class="form-control" required>
            <?php foreach ($grades as $grade): 
              $selected = ($grade['grade_id'] == $class['grade']) ? 'selected' : '';
            ?>
              <option value="<?= $grade['grade_id'] ?>" <?= $selected ?>>
                <?= $grade['grade_code'].' - '.$grade['grade'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Section</label>
          <select name="section" class="form-control" required>
            <?php foreach ($sections as $section): 
              $selected = ($section['section_id'] == $class['section']) ? 'selected' : '';
            ?>
              <option value="<?= $section['section_id'] ?>" <?= $selected ?>>
                <?= $section['section'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">

        <button type="submit" class="btn btn-primary w-100 mt-2">Update Class</button>
      </form>
    </div>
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
    header("Location: class.php");
    exit;
  } 
} else {
  header("Location: class.php");
  exit;
} 
?>
