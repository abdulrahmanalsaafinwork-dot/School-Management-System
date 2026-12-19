<?php 
session_start();
if (isset($_SESSION['admin_id']) && 
    isset($_SESSION['role'])     &&
    isset($_GET['teacher_id'])) {

    if ($_SESSION['role'] == 'Admin') {
      
       include "../DB_connection.php";
       include "data/subject.php";
       include "data/grade.php";
       include "data/section.php";
       include "data/class.php";
       include "data/teacher.php";
       $subjects = getAllSubjects($conn);
       $classes  = getAllClasses($conn);
       
       $teacher_id = $_GET['teacher_id'];
       $teacher = getTeacherById($teacher_id, $conn);

       if ($teacher == 0) {
         header("Location: teacher.php");
         exit;
       }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin - Edit Teacher</title>
	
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
		max-width: 800px;
		margin: 40px auto;
		background: #fff;
		padding: 30px;
		border-radius: 16px;
		box-shadow: 0 6px 18px rgba(0,0,0,0.08);
	}

	h3 {
		color: #800000;
		font-weight: 600;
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

	.checkbox-container {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}

	.checkbox-item {
		background-color: #f1f3f5;
		border-radius: 8px;
		padding: 8px 12px;
		display: flex;
		align-items: center;
		gap: 6px;
	}

	input[type="checkbox"] {
		accent-color: #800000;
		transform: scale(1.1);
	}
	</style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>

    <div class="container mt-5">
        <a href="teacher.php" class="btn btn-dark mb-4">← Go Back</a>

        <!-- Edit Teacher Form -->
        <div class="form-container">
			<h3>Edit Teacher</h3>
			<hr>

			<?php if (isset($_GET['error'])) { ?>
				<div class="alert alert-danger"><?= $_GET['error'] ?></div>
			<?php } ?>
			<?php if (isset($_GET['success'])) { ?>
				<div class="alert alert-success"><?= $_GET['success'] ?></div>
			<?php } ?>

			<form method="post" action="req/teacher-edit.php">
				<div class="row">
					<div class="col-md-6 mb-3">
						<label>First Name</label>
						<input type="text" class="form-control" name="fname" value="<?= $teacher['fname'] ?>">
					</div>
					<div class="col-md-6 mb-3">
						<label>Last Name</label>
						<input type="text" class="form-control" name="lname" value="<?= $teacher['lname'] ?>">
					</div>
				</div>

				<div class="row">
					<div class="col-md-6 mb-3">
						<label>Username</label>
						<input type="text" class="form-control" name="username" value="<?= $teacher['username'] ?>">
					</div>
					<div class="col-md-6 mb-3">
						<label>Employee Number</label>
						<input type="text" class="form-control" name="employee_number" value="<?= $teacher['employee_number'] ?>">
					</div>
				</div>

				<div class="mb-3">
					<label>Address</label>
					<input type="text" class="form-control" name="address" value="<?= $teacher['address'] ?>">
				</div>

				<div class="row">
					<div class="col-md-6 mb-3">
						<label>Date of Birth</label>
						<input type="date" class="form-control" name="date_of_birth" value="<?= $teacher['date_of_birth'] ?>">
					</div>
					<div class="col-md-6 mb-3">
						<label>Phone Number</label>
						<input type="text" class="form-control" name="phone_number" value="<?= $teacher['phone_number'] ?>">
					</div>
				</div>

				<div class="row">
					<div class="col-md-6 mb-3">
						<label>Qualification</label>
						<input type="text" class="form-control" name="qualification" value="<?= $teacher['qualification'] ?>">
					</div>
					<div class="col-md-6 mb-3">
						<label>Email Address</label>
						<input type="email" class="form-control" name="email_address" value="<?= $teacher['email_address'] ?>">
					</div>
				</div>

				<div class="mb-3">
					<label>Gender</label><br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" value="Male" <?= ($teacher['gender'] == 'Male') ? 'checked' : '' ?>>
						<label class="form-check-label">Male</label>
					</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" value="Female" <?= ($teacher['gender'] == 'Female') ? 'checked' : '' ?>>
						<label class="form-check-label">Female</label>
					</div>
				</div>

				<div class="mb-3">
					<label>Subjects</label>
					<div class="checkbox-container">
						<?php 
						  $subject_ids = str_split(trim($teacher['subjects']));
						  foreach ($subjects as $subject) {
							$checked = in_array($subject['subject_id'], $subject_ids);
						?>
						<label class="checkbox-item">
						  <input type="checkbox" name="subjects[]" value="<?= $subject['subject_id'] ?>" <?= $checked ? 'checked' : '' ?>>
						  <?= htmlspecialchars($subject['subject']) ?>
						</label>
						<?php } ?>
					</div>
				</div>

				<div class="mb-3">
					<label>Classes</label>
					<div class="checkbox-container">
						<?php 
						  $class_ids = str_split(trim($teacher['class']));
						  foreach ($classes as $class) { 
							$checked = in_array($class['class_id'], $class_ids);
							$grade = getGradeById($class['grade'], $conn);
							$section = getSectionById($class['section'], $conn);
						?>
						<label class="checkbox-item">
						  <input type="checkbox" name="classes[]" value="<?= $class['class_id'] ?>" <?= $checked ? 'checked' : '' ?>>
						  <?= $grade['grade_code'].'-'.$grade['grade'].$section['section'] ?>
						</label>
						<?php } ?>
					</div>
				</div>

				<input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">

				<button type="submit" class="btn btn-primary w-100 mt-2">Update</button>
			</form>
		</div>

		<!-- Change Password Form -->
		<div class="form-container mt-5">
			<h3>Change Password</h3>
			<hr>
			<?php if (isset($_GET['perror'])) { ?>
				<div class="alert alert-danger"><?= $_GET['perror'] ?></div>
			<?php } ?>
			<?php if (isset($_GET['psuccess'])) { ?>
				<div class="alert alert-success"><?= $_GET['psuccess'] ?></div>
			<?php } ?>

			<form method="post" action="req/teacher-change.php" id="change_password">
				<div class="mb-3">
					<label>Admin Password</label>
					<input type="password" class="form-control" name="admin_pass">
				</div>
				<div class="mb-3">
					<label>New Password</label>
					<div class="input-group">
						<input type="text" class="form-control" name="new_pass" id="passInput">
						<button class="btn btn-outline-secondary" id="gBtn">Random</button>
					</div>
				</div>
				<div class="mb-3">
					<label>Confirm New Password</label>
					<input type="text" class="form-control" name="c_new_pass" id="passInput2">
				</div>

				<input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">

				<button type="submit" class="btn btn-primary w-100 mt-2">Change Password</button>
			</form>
		</div>
	</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
    <script>
        $(document).ready(function(){
             $("#navLinks li:nth-child(2) a").addClass('active');
        });

        // Random Password Generator
        function makePass(length) {
            var result = '';
            var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            for (var i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            $('#passInput').val(result);
            $('#passInput2').val(result);
        }

        $('#gBtn').on('click', function(e){
            e.preventDefault();
            makePass(8);
        });
    </script>
</body>
</html>
<?php 
  } else {
    header("Location: teacher.php");
    exit;
  } 
} else {
	header("Location: teacher.php");
	exit;
} 
?>
