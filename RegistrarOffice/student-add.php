<?php 
session_start();
if (isset($_SESSION['r_user_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Registrar Office') {
      
       include "../DB_connection.php";
       include "data/grade.php";
       include "data/section.php";
       $grades = getAllGrades($conn);
       $sections = getAllSections($conn);

       $fname = $lname = $uname = $address = $email = $pfn = $pln = $ppn = '';
       if (isset($_GET['fname'])) $fname = $_GET['fname'];
       if (isset($_GET['lname'])) $lname = $_GET['lname'];
       if (isset($_GET['uname'])) $uname = $_GET['uname'];
       if (isset($_GET['address'])) $address = $_GET['address'];
       if (isset($_GET['email'])) $email = $_GET['email'];
       if (isset($_GET['pfn'])) $pfn = $_GET['pfn'];
       if (isset($_GET['pln'])) $pln = $_GET['pln'];
       if (isset($_GET['ppn'])) $ppn = $_GET['ppn'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registrar Office - Add Student</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
	<link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      min-height: 100vh;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }
    .form-container {
      max-width: 750px;
      background: #ffffff;
      margin: 60px auto;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .form-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .form-container h3 {
      color: #800000;
      font-weight: 700;
      margin-bottom: 25px;
      text-align: center;
    }
    .form-label {
      font-weight: 600;
      color: #333;
    }
    .btn-primary {
      background-color: #800000;
      border: none;
      border-radius: 10px;
      padding: 10px 20px;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #a00000;
    }
    .btn-secondary {
      background-color: #6c757d;
      border: none;
    }
    .btn-secondary:hover {
      background-color: #5a6268;
    }
    a.btn-back {
      background-color: #800000;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      padding: 8px 16px;
      transition: background-color 0.3s ease;
    }
    a.btn-back:hover {
      background-color: #a00000;
      color: #fff;
    }
    hr {
      border: none;
      height: 1px;
      background-color: #ddd;
      margin: 20px 0;
    }
  </style>
</head>
<body>

  <div class="container">
    <a href="index.php" class="btn-back mt-4 d-inline-block"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>

    <form method="post" action="req/student-add.php" class="form-container">
      <h3>Add New Student</h3>
      
      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger" role="alert"><?=$_GET['error']?></div>
      <?php } ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success" role="alert"><?=$_GET['success']?></div>
      <?php } ?>

      <div class="mb-3">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" name="fname" value="<?=$fname?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" class="form-control" name="lname" value="<?=$lname?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="<?=$address?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="text" class="form-control" name="email_address" value="<?=$email?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="date_of_birth">
      </div>

      <div class="mb-3">
        <label class="form-label">Gender</label><br>
        <input type="radio" name="gender" value="Male" checked> Male
        &nbsp;&nbsp;
        <input type="radio" name="gender" value="Female"> Female
      </div>

      <hr>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" name="username" value="<?=$uname?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
          <input type="text" class="form-control" name="pass" id="passInput">
          <button class="btn btn-secondary" id="gBtn">Random</button>
        </div>
      </div>

      <hr>

      <div class="mb-3">
        <label class="form-label">Parent First Name</label>
        <input type="text" class="form-control" name="parent_fname" value="<?=$pfn?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Parent Last Name</label>
        <input type="text" class="form-control" name="parent_lname" value="<?=$pln?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Parent Phone Number</label>
        <input type="text" class="form-control" name="parent_phone_number" value="<?=$ppn?>">
      </div>

      <hr>

      <div class="mb-3">
        <label class="form-label">Grade</label>
        <div class="row row-cols-3">
          <?php foreach ($grades as $grade): ?>
            <div class="col">
              <input type="radio" name="grade" value="<?=$grade['grade_id']?>"> 
              <?=$grade['grade_code']?>-<?=$grade['grade']?>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Section</label>
        <div class="row row-cols-3">
          <?php foreach ($sections as $section): ?>
            <div class="col">
              <input type="radio" name="section" value="<?=$section['section_id']?>"> 
              <?=$section['section']?>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
  <script>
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
