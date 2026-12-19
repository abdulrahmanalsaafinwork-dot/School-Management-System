<?php
session_start();
// ...existing code...
if (!isset($_SESSION['r_user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['role'] != 'Registrar Office') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";
include "data/student.php";
include "data/grade.php";

// accept search key from GET or POST; empty string means no search yet
$search_key = '';
$search_performed = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['searchKey'])) {
    $search_key = trim($_POST['searchKey']);
    $search_performed = true;
} elseif (isset($_GET['searchKey'])) {
    $search_key = trim($_GET['searchKey']);
    if ($search_key !== '') $search_performed = true;
}

$students = [];
if ($search_performed && $search_key !== '') {
    $students = searchStudents($search_key, $conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Office - Search Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style> body { background: linear-gradient(to right,#b40000ff,#750202ff,#380101ff,#1f0101ff); min-height:100vh; margin:0; }</style>
</head>
<body>
  <div class="container mt-5">
    <!-- preserve session id in navigation -->
    <a href="student-add.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="btn btn-dark">Add New Student</a>
    <a href="index.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="btn btn-dark">Go Back</a>

    <form action="student-search.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" method="post" class="mt-3 n-table">
      <div class="input-group mb-3">
        <input type="text" class="form-control" name="searchKey" value="<?php echo htmlspecialchars($search_key); ?>" placeholder="Search by name, username, ID...">
        <button class="btn btn-primary" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
      </div>
    </form>

    <?php if ($search_performed && empty($students)) { ?>
      <div class="alert alert-info mt-3 n-table">No results found for "<strong><?=htmlspecialchars($search_key)?></strong>"</div>
    <?php } ?>

    <?php if ($search_performed && !empty($students)) { ?>
      <div class="table-responsive">
        <table class="table table-bordered mt-3 n-table">
          <thead>
            <tr>
              <th>#</th><th>ID</th><th>First Name</th><th>Last Name</th><th>Username</th><th>Grade</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 0; foreach ($students as $student) { $i++; ?>
            <tr>
              <th scope="row"><?=$i?></th>
              <td><?=$student['student_id']?></td>
              <td>
                <a href="student-view.php?student_id=<?=$student['student_id']?>&PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>">
                  <?=$student['fname']?>
                </a>
              </td>
              <td><?=$student['lname']?></td>
              <td><?=$student['username']?></td>
              <td>
                <?php
                  $grade = $student['grade'];
                  $g_temp = getGradeById($grade, $conn);
                  if ($g_temp != 0) echo $g_temp['grade_code'].'-'.$g_temp['grade'];
                ?>
              </td>
              <td>
                <a href="student-edit.php?student_id=<?=$student['student_id']?>&PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="btn btn-warning">Edit</a>
                <a href="student-delete.php?student_id=<?=$student['student_id']?>&PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="btn btn-danger">Delete</a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } elseif (!$search_performed) { ?>
      <div class="alert alert-light mt-3 n-table">Enter a search term and press Search.</div>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>