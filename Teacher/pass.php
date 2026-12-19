<?php 
session_start();
if (isset($_SESSION['teacher_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Teacher') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher - Change Password</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      min-height: 100vh;
    }

    .container-box {
      background-color: #fff;
      max-width: 480px;
      width: 90%;
      padding: 30px;
      margin-top: 60px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .container-box:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    h3 {
      color: #750202;
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
    }

    label {
      font-weight: 500;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      padding: 10px;
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #750202;
      box-shadow: 0 0 0 0.2rem rgba(117, 2, 2, 0.2);
    }

    .btn-primary {
      background-color: #750202;
      border: none;
      border-radius: 10px;
      width: 100%;
      padding: 10px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #b40000;
      transform: scale(1.03);
    }

    .btn-secondary {
      border-radius: 8px;
      background-color: #e9ecef;
      color: #333;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-secondary:hover {
      background-color: #d6d6d6;
    }

    .alert {
      border-radius: 10px;
    }

    @media (max-width: 576px) {
      .container-box {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="d-flex justify-content-center align-items-center flex-column">
    <form method="post" class="container-box shadow-sm" action="req/teacher-change.php" id="change_password">
      <h3>Change Password</h3>
      <hr>

      <?php if (isset($_GET['perror'])) { ?>
        <div class="alert alert-danger" role="alert">
          <?= $_GET['perror'] ?>
        </div>
      <?php } ?>

      <?php if (isset($_GET['psuccess'])) { ?>
        <div class="alert alert-success" role="alert">
          <?= $_GET['psuccess'] ?>
        </div>
      <?php } ?>

      <div class="mb-3">
        <label class="form-label">Old Password</label>
        <input type="password" class="form-control" name="old_pass" required>
      </div>

      <div class="mb-3">
        <label class="form-label">New Password</label>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="new_pass" id="passInput" required>
          <button class="btn btn-secondary" id="gBtn">Random</button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input type="text" class="form-control" name="c_new_pass" id="passInput2" required>
      </div>

      <button type="submit" class="btn btn-primary">Change</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script> 
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(5) a").addClass('active');
    });

    function makePass(length) {
      var result = '';
      var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      var charactersLength = characters.length;
      for (var i = 0; i < length; i++) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
      }
      var passInput = document.getElementById('passInput');
      var passInput2 = document.getElementById('passInput2');
      passInput.value = result;
      passInput2.value = result;
    }

    var gBtn = document.getElementById('gBtn');
    gBtn.addEventListener('click', function(e){
      e.preventDefault();
      makePass(8);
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
