<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {

  if ($_SESSION['role'] == 'Admin') {
    include "../DB_connection.php";
    include "data/message.php";
    $messages = getAllMessages($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Messages</title>
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="../css/style.css">

  <style>
    body {
      background: #f5f6fa;
      font-family: 'Poppins', sans-serif; 
      color: #333;
      min-height: 100vh;
    }

    .container {
      background-color: #fff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.05);
    }

    h4 {
      color: #800000;
      font-weight: 600;
      text-align: center;
      margin-bottom: 2rem;
    }

    .accordion-button {
      background-color: #fff;
      border-radius: 10px;
      font-weight: 500;
      color: #333;
      display: flex;
      justify-content: space-between;
      align-items: center;
      text-align: left;
      transition: background-color 0.3s ease, color 0.3s ease;
      box-shadow: none;
    }

    .accordion-button:not(.collapsed) {
      background-color: #800000;
      color: #fff;
    }

    .accordion-button:focus {
      box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.15);
      border-color: #800000;
    }

    .accordion-item {
      border: 1px solid #e0e0e0;
      border-radius: 15px;
      margin-bottom: 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      background-color: #fff;
      transition: box-shadow 0.3s ease;
      overflow: hidden;
    }

    .accordion-item:hover {
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .accordion-body {
      background-color: #fcfcfc;
      border-top: 1px solid #f0f0f0;
      border-radius: 0 0 10px 10px;
      padding: 1.5rem;
    }

    .accordion-body b {
      color: #800000;
    }

    .alert {
      border-radius: 12px;
    }

    .message-meta {
      font-size: 0.9rem;
      color: #666;
      border-top: 1px solid #eee;
      margin-top: 1rem;
      padding-top: 0.5rem;
    }

    .message-preview {
      font-size: 0.85rem;
      color: #777;
      font-weight: 400;
      margin-left: 0.5rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 60%;
    }

    .btn-dark {
      background-color: #333;
      border: none;
    }

    .btn-dark:hover {
      background-color: #555;
    }
    
       h3 {
      font-weight: 600;
      color: #333;
      margin-bottom: 25px;
    }
    .table-container {
  margin-top: 60px; /* ✅ Adds top spacing like your other pages */
}
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

   <div class="container table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Manage Section</h3>
    </div>

    <?php if ($messages != 0) { ?>
      <div class="rounded-4 shadow-sm p-4 bg-white" style="border: 1px solid #e0e0e0;">
        <div class="accordion" id="accordionMessages">
          <?php foreach ($messages as $index => $message) { 
            $preview = strlen($message['message']) > 60 
                       ? substr($message['message'], 0, 60) . "..." 
                       : $message['message'];
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?=$index?>">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse<?=$index?>" aria-expanded="false" aria-controls="collapse<?=$index?>">
                <div class="d-flex align-items-center w-100 justify-content-between">
                  <div class="d-flex align-items-center overflow-hidden">
                    <i class="fa fa-user-circle me-2 text-secondary"></i>
                    <span><?=$message['sender_full_name']?></span>
                    <span class="message-preview"> — <?=$preview?></span>
                  </div>
                </div>
              </button>
            </h2>
            <div id="collapse<?=$index?>" class="accordion-collapse collapse"
              aria-labelledby="heading<?=$index?>" data-bs-parent="#accordionMessages">
              <div class="accordion-body">
                <p><?=$message['message']?></p>
                <div class="message-meta d-flex justify-content-between">
                  <span>Email: <b><?=$message['sender_email']?></b></span>
                  <span><?=$message['date_time']?></span>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div> <!-- end accordion -->
      </div> <!-- end rounded container -->
    <?php } else { ?>
      <div class="alert alert-info text-center mt-5" role="alert">
        <i class="fa fa-info-circle"></i> Inbox is empty!
      </div>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#navLinks li:nth-child(9) a").addClass('active');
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
