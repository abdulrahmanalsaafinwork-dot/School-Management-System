<?php 
session_start();
if (isset($_SESSION['admin_id']) && 
    isset($_SESSION['role']) &&
    isset($_GET['course_id'])) {

    if ($_SESSION['role'] == 'Admin') {
      
       include "../DB_connection.php";
       include "data/subject.php";
       include "data/grade.php";
       $course_id = $_GET['course_id'];
       $course = getSubjectById($course_id, $conn);
       $grades = getAllGrades($conn);

       if ($course == 0) {
         header("Location: course.php");
         exit;
       }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin - Edit Course</title>
	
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
	</style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>

    <div class="container mt-5">
        <a href="course.php" class="btn btn-dark mb-4">← Go Back</a>

        <!-- Edit Course Form -->
        <div class="form-container">
			<h3>Edit Course</h3>
			<hr>

			<?php if (isset($_GET['error'])) { ?>
				<div class="alert alert-danger"><?= $_GET['error'] ?></div>
			<?php } ?>
			<?php if (isset($_GET['success'])) { ?>
				<div class="alert alert-success"><?= $_GET['success'] ?></div>
			<?php } ?>

			<form method="post" action="req/course-edit.php">
				<div class="mb-3">
					<label>Course Name</label>
					<input type="text" class="form-control" name="course_name" value="<?= $course['subject'] ?>" required>
				</div>
				<div class="mb-3">
					<label>Course Code</label>
					<input type="text" class="form-control" name="course_code" value="<?= $course['subject_code'] ?>" required>
				</div>
				<div class="mb-3">
					<label>Grade</label>
					<select name="grade" class="form-select" required>
						<?php foreach ($grades as $grade): ?>
							<option value="<?= $grade['grade_id'] ?>" 
								<?= ($grade['grade_id'] == $course['grade']) ? 'selected' : '' ?>>
								<?= $grade['grade_code'] . ' - ' . $grade['grade'] ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<input type="hidden" name="course_id" value="<?= $course['subject_id'] ?>">

				<button type="submit" class="btn btn-primary w-100 mt-2">Update</button>
			</form>
		</div>
	</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
    <script>
        $(document).ready(function(){
             $("#navLinks li:nth-child(8) a").addClass('active');
        });
    </script>
</body>
</html>
<?php 
  } else {
    header("Location: course.php");
    exit;
  } 
} else {
	header("Location: course.php");
	exit;
} 
?>
