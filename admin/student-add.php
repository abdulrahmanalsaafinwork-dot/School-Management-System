<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {

        include "../DB_connection.php";
        include "data/grade.php";
        include "data/section.php";

        $grades = getAllGrades($conn);
        $sections = getAllSections($conn);

        // Sticky form values
        $fname   = $_GET['fname'] ?? '';
        $lname   = $_GET['lname'] ?? '';
        $uname   = $_GET['uname'] ?? '';
        $address = $_GET['address'] ?? '';
        $email   = $_GET['email'] ?? '';
        $pfn     = $_GET['pfn'] ?? '';
        $pln     = $_GET['pln'] ?? '';
        $ppn     = $_GET['ppn'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Student</title>
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <style>
    body {
      background-color: #f8f9fb;
      min-height: 100vh;
      margin: 0;
      color: #333;
    }

    .form-container {
      background: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      margin: 50px auto;
      max-width: 850px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: 0.3s;
    }

    .form-container:hover {
      box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    h3 {
      color: #800000;
      font-weight: 600;
      margin-bottom: 20px;
      text-align: center;
    }

    hr {
      border: 1px solid #ddd;
      margin-bottom: 25px;
    }

    label.form-label {
      font-weight: 500;
      color: #444;
    }

    .btn-primary {
      background-color: #800000;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #a00000;
      transform: translateY(-2px);
    }

    .btn-dark {
      background-color: #333;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-dark:hover {
      background-color: #555;
      transform: translateY(-2px);
    }

    .alert {
      border-radius: 10px;
      font-size: 14px;
    }

    .input-group .btn-secondary {
      background-color: #800000;
      border: none;
    }

    .input-group .btn-secondary:hover {
      background-color: #a00000;
    }

    input[type="radio"] {
      accent-color: #800000;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    <a href="student.php" class="btn btn-dark mt-4"><i class="fa fa-arrow-left me-1"></i> Go Back</a>

    <form method="post" action="req/student-add.php" class="form-container shadow mt-4">
      <h3><i class="fa fa-user-plus me-2"></i>Add New Student</h3>
      <hr>

      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger text-center" role="alert">
          <?= htmlspecialchars($_GET['error']) ?>
        </div>
      <?php } ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success text-center" role="alert">
          <?= htmlspecialchars($_GET['success']) ?>
        </div>
      <?php } ?>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">First Name</label>
          <input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($fname) ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($lname) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($address) ?>">
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email_address" value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Date of Birth</label>
          <input type="date" class="form-control" name="date_of_birth">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Gender</label><br>
        <input type="radio" name="gender" value="Male" checked> Male
        &nbsp;&nbsp;&nbsp;
        <input type="radio" name="gender" value="Female"> Female
      </div>

      <hr>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($uname) ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Password</label>
          <div class="input-group mb-3">
            <input type="text" class="form-control" id="passInput" name="pass">
            <button class="btn btn-secondary" id="gBtn">Random</button>
          </div>
        </div>
      </div>

      <hr>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Parent First Name</label>
          <input type="text" class="form-control" name="parent_fname" value="<?= htmlspecialchars($pfn) ?>">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Parent Last Name</label>
          <input type="text" class="form-control" name="parent_lname" value="<?= htmlspecialchars($pln) ?>">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Parent Phone Number</label>
          <input type="text" class="form-control" name="parent_phone_number" value="<?= htmlspecialchars($ppn) ?>">
        </div>
      </div>

      <hr>
      <div class="mb-3">
        <label class="form-label">Grade</label>
        <div class="row row-cols-5">
          <?php foreach ($grades as $grade): ?>
            <div class="col">
              <input type="radio" name="grade" value="<?= $grade['grade_id'] ?>"> <?= $grade['grade_code'] ?>-<?= $grade['grade'] ?>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Section</label>
        <div class="row row-cols-5">
          <?php foreach ($sections as $section): ?>
            <div class="col">
              <input type="radio" name="section" value="<?= $section['section_id'] ?>"> <?= $section['section'] ?>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary px-5 py-2">Register Student</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(3) a").addClass('active');

      function makePass(length) {
        var result = '';
        var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        for (var i = 0; i < length; i++) {
          result += characters.charAt(Math.floor(Math.random() * characters.length));
        }
        $('#passInput').val(result);
      }

      $('#gBtn').click(function(e){
        e.preventDefault();
        makePass(6);
      });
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
