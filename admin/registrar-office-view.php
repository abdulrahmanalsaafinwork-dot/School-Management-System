<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'Admin') {
       include "../DB_connection.php";
       include "data/registrar_office.php";

       if(isset($_GET['r_user_id'])){

       $r_user_id = $_GET['r_user_id'];
       $r_user = getR_usersById($r_user_id,$conn);    
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin - Registrar Office User</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="../css/style.css">
	<link rel="icon" href="../data_logo-removebg-preview.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .profile-card {
            max-width: 450px;
            margin: 80px auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 30px;
            text-align: center;
        }
        .profile-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .profile-card h4 {
            color: #800000;
            font-weight: 600;
            margin-top: 10px;
        }
        .profile-card .username {
            color: #6c757d;
            font-size: 15px;
            background: #f1f1f1;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .profile-card .info-item {
            text-align: left;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }
        .profile-card .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #212529;
        }
        .btn-back {
            display: inline-block;
            margin-top: 25px;
            background-color: #800000;
            color: #fff;
            border-radius: 8px;
            padding: 8px 18px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background-color: #a00000;
        }
    </style>
</head>
<body>
    <?php include "inc/navbar.php"; ?>
    
    <?php if ($r_user != 0) { ?>
    <div class="container">
        <div class="profile-card">
            <img src="../img/registrar-office-<?=$r_user['gender']?>.jpg" alt="Profile Image">
            <h4><?=$r_user['fname']?> <?=$r_user['lname']?></h4>
            <p class="username">@<?=$r_user['username']?></p>

            <div class="info-item"><span class="info-label">Employee Number:</span> <?=$r_user['employee_number']?></div>
            <div class="info-item"><span class="info-label">Address:</span> <?=$r_user['address']?></div>
            <div class="info-item"><span class="info-label">Date of Birth:</span> <?=$r_user['date_of_birth']?></div>
            <div class="info-item"><span class="info-label">Phone Number:</span> <?=$r_user['phone_number']?></div>
            <div class="info-item"><span class="info-label">Qualification:</span> <?=$r_user['qualification']?></div>
            <div class="info-item"><span class="info-label">Email:</span> <?=$r_user['email_address']?></div>
            <div class="info-item"><span class="info-label">Gender:</span> <?=$r_user['gender']?></div>
            <div class="info-item"><span class="info-label">Date Joined:</span> <?=$r_user['date_of_joined']?></div>

            <a href="registrar-office.php" class="btn-back">Go Back</a>
        </div>
    </div>
    <?php } else {
        header("Location: registrar-office.php");
        exit;
    } ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>	
    <script>
        $(document).ready(function(){
             $("#navLinks li:nth-child(7) a").addClass('active');
        });
    </script>

</body>
</html>
<?php 
    } else {
        header("Location: registrar-office.php");
        exit;
    }

  } else {
    header("Location: ../login.php");
    exit;
  } 
} else {
	header("Location: ../login.php");
	exit;
} 
?>
