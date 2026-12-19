
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container-fluid">
      <!-- Logo + Brand -->
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="../data_logo-removebg-preview.png" width="42" class="me-2" alt="Logo">
        <span class="fw-semibold text-dark">School Admin</span>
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
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'teacher.php' || $current_page == 'teacher-add.php' || $current_page == 'teacher-edit.php') ? 'active' : ''; ?>" href="teacher.php">Teachers</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'student.php' || $current_page == 'student-add.php' || $current_page == 'student-edit.php') ? 'active' : ''; ?>" href="student.php">Students</a></li>

          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'grade.php' || $current_page == 'grade-add.php' || $current_page == 'grade-edit.php') ? 'active' : ''; ?>" href="grade.php">Grade</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'section.php' || $current_page == 'section-add.php' || $current_page == 'section-edit.php') ? 'active' : ''; ?>" href="section.php">Section</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'class.php' || $current_page == 'class-add.php' || $current_page == 'class-edit.php') ? 'active' : ''; ?>" href="class.php">Class</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'registrar-office.php' || $current_page == 'registrar-office-add.php' || $current_page == 'registrar-office-edit.php') ? 'active' : ''; ?>" href="registrar-office.php">Registrar Office</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'course.php' || $current_page == 'course-add.php' || $current_page == 'course-edit.php') ? 'active' : ''; ?>" href="course.php">Course</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'message.php') ? 'active' : ''; ?>" href="message.php">Message</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>" href="admin.php">Chatbot</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>" href="settings.php">Settings</a></li>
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