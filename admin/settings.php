<?php
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
  if ($_SESSION['role'] == 'Admin') {
    include "../DB_connection.php";
    include "data/setting.php";
    include "data/news.php";
    $setting = getSetting($conn);
    $newsList = getAllNews($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Settings & News</title>
  <link rel="icon" href="../data_logo-removebg-preview.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <style>
    body { background: #f5f6fa; font-family: 'Poppins', sans-serif; color: #333; min-height: 100vh; }

    .table-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.05);
      padding: 30px;
      margin-top: 40px;
    }

    h3 { font-weight: 600; color: #333; margin-bottom: 25px; }

    .n-table {
      border-collapse: separate;
      border-spacing: 0;
      width: 100%;
      border-radius: 12px;
      overflow: hidden;
    }

    .n-table thead th {
      background: #f0f2f5;
      color: #333;
      font-weight: 600;
      text-transform: uppercase;
      padding: 14px;
      border-bottom: 2px solid #e5e7eb;
    }

    .n-table tbody tr {
      transition: all 0.2s ease-in-out;
      border-bottom: 1px solid #eee;
    }

    .n-table tbody tr:hover {
      background-color: #f3f9ff;
      transform: scale(1.01);
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .n-table td, .n-table th { padding: 14px 16px; vertical-align: middle; }

    .btn-dark {
      background-color: #333;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-dark:hover {
      background-color: #000;
      transform: translateY(-2px);
    }

    .btn-warning {
      background-color: #007bff;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      font-weight: 500;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-warning:hover { background-color: #0066d6; }

    .btn-danger {
      background-color: #ff4d4d;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      font-weight: 500;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-danger:hover { background-color: #e63b3b; }

    .alert { border-radius: 8px; font-weight: 500; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }

    .news-image {
      width: 80px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #ddd;
    }

    .n-table th:last-child, .n-table td:last-child {
      text-align: center;
      white-space: nowrap;
    }
  </style>
</head>
<body>
  <?php include "inc/navbar.php"; ?>

  <div class="container">
    
    <!-- SETTINGS CONTAINER -->
    <div class="table-container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Settings</h3>
      </div>

      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php } elseif (isset($_GET['success'])) { ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
      <?php } ?>

      <form method="post" action="req/setting-edit.php">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">School Name</label>
            <input type="text" class="form-control" name="school_name" value="<?= htmlspecialchars($setting['school_name'] ?? '') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Slogan</label>
            <input type="text" class="form-control" name="slogan" value="<?= htmlspecialchars($setting['slogan'] ?? '') ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Current Year</label>
            <input type="text" class="form-control" name="current_year" value="<?= htmlspecialchars($setting['current_year'] ?? '') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Current Semester</label>
            <input type="text" class="form-control" name="current_semester" value="<?= htmlspecialchars($setting['current_semester'] ?? '') ?>" required>
          </div>
        </div>
        <div class="text-end">
          <button type="submit" class="btn btn-dark">Update Settings</button>
        </div>
      </form>
    </div>

    <!-- NEWS CONTAINER -->
    <div class="table-container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>News Management</h3>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addNewsModal"><i class="fa fa-plus"></i> Add News</button>
      </div>

      <?php if (empty($newsList)) { ?>
        <div class="alert alert-info text-center">No news yet.</div>
      <?php } else { ?>
        <div class="table-responsive">
          <table class="table n-table align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $i=1; foreach ($newsList as $n): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td>
                    <?php if (!empty($n['image']) && file_exists(__DIR__ . "/../uploads/news/" . $n['image'])): ?>
                      <img src="../uploads/news/<?= htmlspecialchars($n['image']) ?>" class="news-image">
                    <?php else: ?>
                      <span class="text-muted">No image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($n['title']) ?></td>
                  <td><?= htmlspecialchars($n['created_at']) ?></td>
                  <td>
                    <button type="button" class="btn btn-warning btn-sm editNewsBtn"
                      data-id="<?= $n['id'] ?>"
                      data-title="<?= htmlspecialchars($n['title'] ?? '', ENT_QUOTES) ?>"
                      data-content="<?= htmlspecialchars($n['content'] ?? '', ENT_QUOTES) ?>"
                      data-image="<?= htmlspecialchars($n['image'] ?? '', ENT_QUOTES) ?>"
                    >Edit</button>

                    <a href="req/news-delete.php?id=<?= $n['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this news?');">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- ADD NEWS MODAL -->
  <div class="modal fade" id="addNewsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form action="req/news-add.php" method="post" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Add News</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Title</label>
              <input name="title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Content</label>
              <textarea name="content" rows="6" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Image (optional)</label>
              <input type="file" name="image" accept="image/*" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
            <button class="btn btn-dark" type="submit">Save News</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- EDIT NEWS MODAL -->
  <div class="modal fade" id="editNewsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form action="req/news-edit.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" id="editNewsId">
          <div class="modal-header">
            <h5 class="modal-title">Edit News</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Title</label>
              <input id="editNewsTitle" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Content</label>
              <textarea id="editNewsContent" name="content" rows="6" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Replace Image (optional)</label>
              <input type="file" name="image" accept="image/*" class="form-control">
              <div id="currentImagePreview" class="mt-2"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
            <button class="btn btn-dark" type="submit">Update News</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Safe modal opener
  function openEditModal(id, title, content, image) {
    // Set values
    document.getElementById('editNewsId').value = id;
    document.getElementById('editNewsTitle').value = title || '';
    document.getElementById('editNewsContent').value = content || '';

    const preview = document.getElementById('currentImagePreview');
    if (image && image !== "null" && image !== "") {
      preview.innerHTML = '<img src="../uploads/news/' + image + '" style="max-width:150px;border-radius:6px;">';
    } else {
      preview.innerHTML = '<div class="text-muted">No current image</div>';
    }

    // Open Bootstrap 5 modal
    const modalEl = document.getElementById('editNewsModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  // Ensure Bootstrap JS is loaded before use and attach delegated handler
  document.addEventListener("DOMContentLoaded", function() {
    $("#navLinks li:nth-child(6) a").addClass('active');

    // Delegated click handler for edit buttons to avoid inline JS quoting issues
    document.addEventListener('click', function(e){
      const btn = e.target.closest('.editNewsBtn');
      if (!btn) return;
      const id = btn.dataset.id ? parseInt(btn.dataset.id, 10) : 0;
      const title = btn.dataset.title || '';
      const content = btn.dataset.content || '';
      const image = btn.dataset.image || '';
      openEditModal(id, title, content, image);
    });
  });
</script>

</body>
</html>
<?php 
  } else { header("Location: ../login.php"); exit; }
} else { header("Location: ../login.php"); exit; } 
?>