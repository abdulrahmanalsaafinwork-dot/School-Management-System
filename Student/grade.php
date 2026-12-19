<?php 
session_start();
if (isset($_SESSION['student_id']) && 
    isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Student') {
     include "../DB_connection.php";
     include "data/score.php";
     include "data/subject.php";

     $student_id = $_SESSION['student_id'];
     $scores = getScoreById($student_id, $conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student - Grade Summary</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="../css/style.css">
  
  <style>
    body {
      background-color: #f8f9fb;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      color: #333;
    }

    .container-grade {
      margin-top: 60px;
      margin-bottom: 60px;
    }

    h2 {
      color: #800000;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
    }

    table {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    th {
      background-color: #800000 !important;
      color: white;
      font-weight: 500;
      text-align: center;
      vertical-align: middle !important;
    }

    td {
      vertical-align: middle !important;
      text-align: center;
    }

    caption {
      caption-side: top !important;
      font-weight: 600;
      font-size: 1.1rem;
      color: #800000;
      text-align: left;
      margin-bottom: 10px;
    }

    .border {
      border-radius: 6px !important;
      background-color: #fff5f5;
      border: 1px solid #e0e0e0 !important;
      color: #800000;
      font-size: 14px;
      padding: 3px 6px !important;
    }

    .alert-info {
      background-color: #fff;
      border: 1px solid #dee2e6;
      color: #555;
      border-radius: 15px;
      text-align: center;
      width: 50%;
      margin: 80px auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .table-responsive {
      background: #fff;
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      margin-bottom: 40px;
    }

    .footer {
      text-align: center;
      color: #999;
      font-size: 14px;
      margin-top: 60px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <?php 
    include "inc/navbar.php";
    if ($scores != 0) {
  ?>
  
  <div class="container-grade">
    <h2>Grade Summary</h2>

    <div class="d-flex flex-column align-items-center">
      <?php  
        $check = 0;
        foreach ($scores as $score) { 
          if ($score['year'] == $check) {
            $check = $score['year'];
            $csubject = getSubjectById($score['subject_id'], $conn);
      ?>
      <tr>
        <td><?=$csubject['subject_code']?></th>
        <td><?=$csubject['subject']?></th>
        <td>
          <?php 
              $total = 0;
              $outOf = 0;
              $results = explode(',', trim($score['results']));
              foreach ($results as $result) {
                $temp = explode(' ', trim($result));
                $total += $temp[0]; 
                $outOf += $temp[1]; 
          ?>
          <small class="border p-1">
            <?=$temp[0]?> / <?=$temp[1]?>
          </small>&nbsp;
          <?php } ?>
        </th>
        <th><?=$total?> / <?=$outOf?></th>
        <th><?php echo gradeCalc($total); ?></th>
        <th><?=$score['semester']?></th>
      </tr>
      <?php 
          } else { 
            $check = $score['year'];
            $csubject = getSubjectById($score['subject_id'], $conn);
      ?>
      <div class="table-responsive" style="width: 95%; max-width: 900px;">
        <table class="table table-bordered mb-5">
          <caption>Year - <?=$score['year']?></caption>
          <thead>
            <tr>
              <th scope="col">Course Code</th>
              <th scope="col">Course Title</th>
              <th scope="col">Results</th>
              <th scope="col">Total</th>
              <th scope="col">Grade</th>
              <th scope="col">Semester</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?=$csubject['subject_code']?></th>
              <td><?=$csubject['subject']?></th>
              <td>
                <?php 
                    $total = 0;
                    $outOf = 0;
                    $results = explode(',', trim($score['results']));
                    foreach ($results as $result) { 
                      $temp = explode(' ', trim($result));
                      $total += $temp[0];
                      $outOf += $temp[1];
                ?>
                <small class="border p-1">
                  <?=$temp[0]?> / <?=$temp[1]?>
                </small>&nbsp;
                <?php } ?>
              </th>
              <th><?=$total?> / <?=$outOf?></th>
              <th><?php echo gradeCalc($total); ?></th>
              <th><?=$score['semester']?></th>
            </tr>
      <?php } if ($score['year'] != $check) { ?>   
          </tbody>
        </table>
      </div><br />  
      <?php } } ?>
    </div>
  </div>

  <?php } else { ?>
    <div class="alert alert-info" role="alert">
      No grade records found!
    </div>
  <?php } ?>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>  
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(2) a").addClass('active');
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
