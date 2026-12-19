<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
  if ($_SESSION['role'] == 'Admin') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Section</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      background-color: #f8f9fb;
      font-family: 'Poppins', sans-serif;
    }

    .form-container {
      max-width: 500px;
      margin: 60px auto;
      background: #ffffff;
      padding: 40px 35px;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .form-container:hover {
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .form-container h3 {
      font-weight: 600;
      color: #800000;
      text-align: center;
      margin-bottom: 20px;
    }

    .btn-primary {
      background-color: #800000;
      border-color: #800000;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #a00000;
      border-color: #a00000;
    }

    .btn-dark {
      background-color: #333;
      border-color: #333;
    }

    .btn-dark:hover {
      background-color: #000;
      border-color: #000;
    }

    .alert {
      border-radius: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    <a href="section.php" class="btn btn-dark mt-4">
      <i class="fa fa-arrow-left"></i> Go Back
    </a>

    <div class="form-container shadow-sm">
      <form method="post" action="req/section-add.php">
        <h3>Add New Section</h3>
        <hr>

        <?php if (isset($_GET['error'])) { ?>
          <div class="alert alert-danger text-center" role="alert">
            <?= $_GET['error'] ?>
          </div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
          <div class="alert alert-success text-center" role="alert">
            <?= $_GET['success'] ?>
          </div>
        <?php } ?>

        <div class="mb-3">
          <label class="form-label">Section Name</label>
          <input type="text" class="form-control" name="section" placeholder="Enter section name" required>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary py-2">Create Section
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(5) a").addClass('active');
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
