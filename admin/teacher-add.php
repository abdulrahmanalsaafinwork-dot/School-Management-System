<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
      
       include "../DB_connection.php";
       include "data/subject.php";
       include "data/grade.php";
       include "data/section.php";
       include "data/class.php";
       $subjects = getAllSubjects($conn);
       $classes = getAllClasses($conn);

       $fname = $_GET['fname'] ?? '';
       $lname = $_GET['lname'] ?? '';
       $uname = $_GET['uname'] ?? '';
       $address = $_GET['address'] ?? '';
       $en = $_GET['en'] ?? '';
       $pn = $_GET['pn'] ?? '';
       $qf = $_GET['qf'] ?? '';
       $email = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Teacher</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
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
      max-width: 700px;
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
    }

    .btn-dark:hover {
      background-color: #555;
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

    .checkbox-container {
      display: flex;
      flex-wrap: wrap;
      gap: 10px 18px;
      padding: 15px;
      background-color: #fafafa;
      border-radius: 10px;
      border: 1px solid #e5e5e5;
    }

    .form-check {
      flex: 1 1 calc(50% - 10px);
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
      min-width: 140px;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    <a href="teacher.php" class="btn btn-dark mt-4"><i class="fa fa-arrow-left me-1"></i> Go Back</a>

    <form method="post" class="form-container shadow mt-4" action="req/teacher-add.php">
      <h3><i class="fa fa-user-plus me-2"></i>Add Teacher</h3>
      <hr>

      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger text-center"><?= $_GET['error'] ?></div>
      <?php } ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success text-center"><?= $_GET['success'] ?></div>
      <?php } ?>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">First Name</label>
          <input type="text" class="form-control" value="<?= $fname ?>" name="fname">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" class="form-control" value="<?= $lname ?>" name="lname">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" value="<?= $uname ?>" name="username">
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="pass" id="passInput">
          <button class="btn btn-secondary" id="gBtn">Random</button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" value="<?= $address ?>" name="address">
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Employee Number</label>
          <input type="text" class="form-control" value="<?= $en ?>" name="employee_number">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control" value="<?= $pn ?>" name="phone_number">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Qualification</label>
        <input type="text" class="form-control" value="<?= $qf ?>" name="qualification">
      </div>

      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="text" class="form-control" value="<?= $email ?>" name="email_address">
      </div>

      <div class="mb-3">
        <label class="form-label">Gender</label><br>
        <input type="radio" value="Male" checked name="gender"> Male
        &nbsp;&nbsp;&nbsp;
        <input type="radio" value="Female" name="gender"> Female
      </div>

      <div class="mb-4">
        <label class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="date_of_birth">
      </div>

      <div class="mb-3">
        <label class="form-label">Subjects</label>
        <div class="checkbox-container">
          <?php foreach ($subjects as $subject): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="subjects[]" value="<?= $subject['subject_id'] ?>">
              <label class="form-check-label"><?= $subject['subject'] ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Classes</label>
        <div class="checkbox-container">
          <?php foreach ($classes as $class): 
            $grade = getGradeById($class['grade'], $conn);
            $section = getSectionById($class['section'], $conn); 
          ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="classes[]" value="<?= $class['class_id'] ?>">
              <label class="form-check-label"><?= $grade['grade_code'] ?>-<?= $grade['grade'] . $section['section'] ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary px-5 py-2">Add Teacher</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>  
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(2) a").addClass('active');
    });

    function makePass(length) {
      var result = '';
      var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      for (var i = 0; i < length; i++) {
        result += characters.charAt(Math.floor(Math.random() * characters.length));
      }
      document.getElementById('passInput').value = result;
    }

    document.getElementById('gBtn').addEventListener('click', function(e){
      e.preventDefault();
      makePass(6);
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
