
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
  <div class="container-fluid">
    <!-- Logo + Brand -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="../data_logo-removebg-preview.png" width="42" class="me-2" alt="Logo">
      <span class="fw-semibold text-dark">School Teacher</span>
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation Links -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <?php 
        $current_page = basename($_SERVER['PHP_SELF']); // Get the current page name
        ?>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'classes.php') ? 'active' : ''; ?>" href="classes.php">Classes</a></li>
        <li class="nav-item">
    <a class="nav-link <?php 
        echo ($current_page == 'students.php' || 
              $current_page == 'students_of_class.php' || 
              $current_page == 'student-grade.php') ? 'active' : ''; 
    ?>" href="students.php">Students</a>
</li>
        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'pass.php') ? 'active' : ''; ?>" href="pass.php">Change Password</a></li>
      </ul>

      <!-- Logout Button -->
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-secondary rounded-pill px-3" href="../logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>