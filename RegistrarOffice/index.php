
<?php
session_start();
if (isset($_SESSION['r_user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Registrar Office') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Office - Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  <link rel="icon" href="../data_logo-removebg-preview.png">
<link rel="stylesheet" href="../css/style.css?v=<?php echo time(); ?>">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="registrar">


    <!-- Dashboard Container -->
    <div class="dashboard-container fade-in">
        <h2 class="dashboard-title mt-4 mb-4">Registrar Office Dashboard</h2>

        <div class="dashboard-grid">
            <a href="student-add.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="dashboard-card fade-in">
                <i class="fa fa-user-plus card-icon"></i>
                <h5>Register Student</h5>
                <p>Register a new student</p>
            </a>
            
            <a href="student.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="dashboard-card fade-in">
                <i class="fa fa-users card-icon"></i>
                <h5>All Students</h5>
                <p>View all students</p>
            </a>

            <a href="../logout.php?PHPSESSID=<?php echo htmlspecialchars(session_id()); ?>" class="dashboard-card logout-card fade-in">
                <i class="fa fa-sign-out card-icon"></i>
                <h5>Logout</h5>
                <p>Exit your account</p>
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function(){
            // Smooth fade-in effect
            $(".fade-in").each(function(i){
                $(this).delay(100 * i).queue(function(){
                    $(this).addClass('visible');
                });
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