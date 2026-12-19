<?php 
session_start();
if (isset($_SESSION['student_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Student') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student - Change Password</title>
	<link rel="icon" href="../data_logo-removebg-preview.png">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
      <link rel="stylesheet" href="../css/style.css">

	<style>
	  body {
	    background-color: #f8f9fb;
	    font-family: 'Poppins', sans-serif;
	    color: #333;
	    min-height: 100vh;
	  }

	  .form-card {
	    background: #fff;
	    border-radius: 15px;
	    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
	    width: 100%;
	    max-width: 520px;
	  }

	  .form-card h3 {
	    color: #800000;
	    font-weight: 600;
	    text-align: center;
	  }

	  .form-control {
	    border-radius: 10px;
	  }

	  .btn-primary {
	    background-color: #800000;
	    border-color: #800000;
	    border-radius: 10px;
	    transition: all 0.3s ease;
	    width: 100%;
	  }

	  .btn-primary:hover {
	    background-color: #a00000;
	    border-color: #a00000;
	  }

	  .btn-secondary {
	    background-color: #f1f1f1;
	    color: #800000;
	    border-radius: 10px;
	    border: 1px solid #ddd;
	    transition: 0.3s;
	  }

	  .btn-secondary:hover {
	    background-color: #e6e6e6;
	  }

	  .eye-btn {
	    background: transparent;
	    border: none;
	    color: #666;
	    padding: 6px 10px;
	    font-size: 1rem;
	  }

	  .eye-btn:focus {
	    outline: none;
	    box-shadow: none;
	  }

	  .alert {
	    border-radius: 10px;
	  }

	  .form-container {
	    display: flex;
	    justify-content: center;
	    align-items: center;
	    flex-direction: column;
	    padding: 50px 15px;
	  }

	  .input-group .btn {
	    border-top-left-radius: 0;
	    border-bottom-left-radius: 0;
	  }

	</style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="form-container">
    <form method="post"
          class="form-card shadow p-4 my-5"
          action="req/student-change.php"
          id="change_password">

      <h3>Change Password</h3>
      <hr>

      <?php if (isset($_GET['perror'])) { ?>
        <div class="alert alert-danger text-center" role="alert">
          <?=$_GET['perror']?>
        </div>
      <?php } ?>
      <?php if (isset($_GET['psuccess'])) { ?>
        <div class="alert alert-success text-center" role="alert">
          <?=$_GET['psuccess']?>
        </div>
      <?php } ?>

      <div class="mb-3">
        <label class="form-label">Old Password</label>
        <div class="input-group">
          <input type="password"
                 class="form-control"
                 name="old_pass"
                 id="old_pass"
                 required>
          <button type="button" class="eye-btn" id="toggleOld" title="Show / Hide">
            <i class="fa fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">New Password</label>
        <div class="input-group">
          <input type="password"
                 class="form-control"
                 name="new_pass"
                 id="passInput"
                 required>
          <button type="button" class="btn btn-secondary" id="gBtn" title="Generate random password">
            Random
          </button>
          <button type="button" class="eye-btn" id="toggleNew" title="Show / Hide">
            <i class="fa fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <div class="input-group">
          <input type="password"
                 class="form-control"
                 name="c_new_pass"
                 id="passInput2"
                 required>
          <button type="button" class="eye-btn" id="toggleConfirm" title="Show / Hide">
            <i class="fa fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit"
              class="btn btn-primary">
        Change Password
      </button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(3) a").addClass('active');
    });

    // Generate random password and fill both new and confirm fields
    function makePass(length) {
        var result = '';
        var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        var charactersLength = characters.length;
        for (var i = 0; i < length; i++) {
          result += characters.charAt(Math.floor(Math.random() * charactersLength));
        }
        document.getElementById('passInput').value = result;
        document.getElementById('passInput2').value = result;
    }

    // Random button - generates 8 characters
    document.getElementById('gBtn').addEventListener('click', function(e){
      e.preventDefault();
      makePass(8);
    });

    // Toggle visibility helper
    function toggleField(fieldId, btnIconSelector) {
      var fld = document.getElementById(fieldId);
      if (!fld) return;
      if (fld.type === "password") {
        fld.type = "text";
        $(btnIconSelector).removeClass('fa-eye').addClass('fa-eye-slash');
      } else {
        fld.type = "password";
        $(btnIconSelector).removeClass('fa-eye-slash').addClass('fa-eye');
      }
    }

    // Old password toggle
    document.getElementById('toggleOld').addEventListener('click', function(e){
      e.preventDefault();
      toggleField('old_pass', '#toggleOld i');
    });

    // New password toggle
    document.getElementById('toggleNew').addEventListener('click', function(e){
      e.preventDefault();
      toggleField('passInput', '#toggleNew i');
    });

    // Confirm password toggle
    document.getElementById('toggleConfirm').addEventListener('click', function(e){
      e.preventDefault();
      toggleField('passInput2', '#toggleConfirm i');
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
