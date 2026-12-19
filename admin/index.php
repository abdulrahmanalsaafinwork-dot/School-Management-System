<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin - Dashboard</title>

	<!-- Bootstrap & Fonts -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css?v=<?php echo time(); ?>">
	<link rel="icon" href="../data_logo-removebg-preview.png">
  	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=psychology" />
</head>
<body class="admin">
    <!-- Navbar -->
    <?php include "inc/navbar.php"; ?>

    <!-- Dashboard Container -->
    <div class="dashboard-container fade-in">
        <h2 class="dashboard-title mt-4 mb-4">Admin Dashboard</h2>

        <div class="dashboard-grid">
            
            <a href="teacher.php" class="dashboard-card fade-in">
                <i class="fa fa-user-md card-icon"></i>
                <h5>Teachers</h5>
                <p>Manage teacher information</p>
            </a>
            
            <a href="student.php" class="dashboard-card fade-in">
                <i class="fa fa-graduation-cap card-icon"></i>
                <h5>Students</h5>
                <p>View and manage students</p>
            </a>
            
            <a href="registrar-office.php" class="dashboard-card fade-in">
                <i class="fa fa-pencil-square card-icon"></i>
                <h5>Registrar Office</h5>
                <p>Academic record management</p>
            </a>
            
            <a href="class.php" class="dashboard-card fade-in">
                <i class="fa fa-cubes card-icon"></i>
                <h5>Class</h5>
                <p>Manage class details</p>
            </a>
            
            <a href="section.php" class="dashboard-card fade-in">
                <i class="fa fa-columns card-icon"></i>
                <h5>Section</h5>
                <p>Organize class sections</p>
            </a>
            
            <a href="grade.php" class="dashboard-card fade-in">
                <i class="fa fa-level-up card-icon"></i>
                <h5>Grade</h5>
                <p>Student grade management</p>
            </a>
            
            <a href="course.php" class="dashboard-card fade-in">
                <i class="fa fa-book card-icon"></i>
                <h5>Course</h5>
                <p>Manage offered courses</p>
            </a>
            
            <a href="message.php" class="dashboard-card fade-in">
                <i class="fa fa-envelope card-icon"></i>
                <h5>Message</h5>
                <p>Check and respond to messages</p>
            </a>

            <a href="admin.php" class="dashboard-card settings-card fade-in">
                 <span class="material-symbols-outlined card-icon">psychology</span>
                 <h5>Chatbot</h5>
                 <p>Your virtual assistant for quick and easy support</p>
            </a>

            <!-- Special Cards -->
            <a href="settings.php" class="dashboard-card settings-card fade-in">
                <i class="fa fa-cogs card-icon"></i>
                <h5>Settings</h5>
                <p>System configuration and customization</p>
            </a>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
    <script>
        $(document).ready(function(){
            // Fix: correctly select the dashboard link
            $(".navbar-nav .nav-item:first-child a").addClass('active');

            // Smooth fade-in fix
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
