<?php
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {

include 'ai_config.php';

// Handle Add FAQ
if (isset($_POST['add_faq'])) {
    $category = $_POST['category'];
    $question = $_POST['question'];
    $answer   = $_POST['answer'];

    $stmt = $conn->prepare("INSERT INTO faqs (category, question, answer) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $category, $question, $answer);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?page=faqs");
    exit;
}

// Handle Edit FAQ
if (isset($_POST['edit_faq'])) {
    $id       = $_POST['id'];
    $category = $_POST['category'];
    $question = $_POST['question'];
    $answer   = $_POST['answer'];

    $stmt = $conn->prepare("UPDATE faqs SET category=?, question=?, answer=? WHERE id=?");
    $stmt->bind_param("sssi", $category, $question, $answer, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?page=faqs");
    exit;
}

// Handle Delete FAQ
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM faqs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?page=faqs");
    exit;
}

$page = $_GET['page'] ?? 'faqs';
$faq_result = $conn->query("SELECT * FROM faqs ORDER BY id DESC");
$chat_result = $conn->query("SELECT * FROM chat_history ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - chatbot</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="icon" href="../data_logo-removebg-preview.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
body {
    background: #f5f6fa;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    margin: 0;
}

.table-container {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    padding: 30px;
    margin-top: 60px;
}

.n-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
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

.n-table tbody tr:nth-child(even) {
    background-color: #fafafa;
}

.n-table tbody tr:hover {
    background-color: #f3f9ff;
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.n-table td, .n-table th {
    padding: 14px 16px;
    vertical-align: middle;
}

.n-table td.answer-col {
    max-width: 300px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ===== Unified Button Styles (Matches course.php) ===== */
.btn-dark {
    background-color: #333;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    font-weight: 500;
    color: #fff;
    transition: all 0.3s ease;
    margin-right: 8px;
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

.btn-warning:hover {
    background-color: #0066d6;
}

.btn-danger {
    background-color: #ff4d4d;
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    font-weight: 500;
    color: #fff;
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background-color: #e63b3b;
}

/* Navbar actions */
.navbar-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

/* Active button (for FAQs or Chat tab) */
.btn-dark.active {
    background-color: #333;
}

.btn-dark.active:hover {
    background-color: #000;
}

.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: #fff;
    padding: 25px;
    width: 500px;
    border-radius: 10px;
    position: relative;
}

.modal-content input, 
.modal-content textarea {
    width: 100%;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.modal-content button {
    width: 100%;
    border-radius: 8px;
    padding: 10px;
}

.close {
    position: absolute;
    top: 10px; right: 15px;
    font-size: 24px;
    cursor: pointer;
    color: #888;
}

@media (max-width: 768px) {
    .modal-content { width: 90%; }
}

h3 {
    font-weight: 600;
    color: #333;
    margin-bottom: 25px;
}
</style>
</head>

<body>
<?php include "inc/navbar.php"; ?>

<div class="container table-container">
    <div class="d-flex justify-content-between align-items-center">
        <h3>Chatbot</h3>
        <div class="navbar-actions">
            <?php if($page == 'faqs' || 'chat'): ?>
            <button class="btn btn-dark" onclick="openModal('addModal')"><i class="fa fa-plus"></i> Add FAQ</button>
            <?php endif; ?>
            <a href="admin.php?page=faqs" class="btn btn-dark <?= $page=='faqs'?'active':'' ?>">FAQs</a>
            <a href="admin.php?page=chat" class="btn btn-dark <?= $page=='chat'?'active':'' ?>">Chat History</a>
        </div>
    </div>

    <?php if ($page == 'faqs'): ?>
    <div class="table-responsive mt-3">
        <table class="table n-table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Question</th>
                    <th class="answer-col">Answer</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; while($row=$faq_result->fetch_assoc()): $i++; ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= htmlspecialchars($row['question']) ?></td>
                    <td class="answer-col"><?= htmlspecialchars($row['answer']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id'] ?>,'<?= htmlspecialchars(addslashes($row['category'])) ?>','<?= htmlspecialchars(addslashes($row['question'])) ?>','<?= htmlspecialchars(addslashes($row['answer'])) ?>')">Edit</button>
                        <a href="admin.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this FAQ?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php elseif ($page == 'chat'): ?>
    <div class="table-responsive mt-3">
        <table class="table n-table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User Message</th>
                    <th>Bot Response</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; while($row=$chat_result->fetch_assoc()): $i++; ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($row['user_message']) ?></td>
                    <td><?= htmlspecialchars($row['bot_response']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Add FAQ Modal -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addModal')">&times;</span>
        <h4 class="text-center mb-3">Add FAQ</h4>
        <form method="POST">
            <input type="text" name="category" placeholder="Category" required>
            <input type="text" name="question" placeholder="Question" required>
            <textarea name="answer" placeholder="Answer" rows="4" required></textarea>
            <button type="submit" name="add_faq" class="btn btn-dark mt-2">Add FAQ</button>
        </form>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editModal')">&times;</span>
        <h4 class="text-center mb-3">Edit FAQ</h4>
        <form method="POST">
            <input type="hidden" name="id" id="edit-id">
            <input type="text" name="category" id="edit-category" required>
            <input type="text" name="question" id="edit-question" required>
            <textarea name="answer" id="edit-answer" rows="4" required></textarea>
            <button type="submit" name="edit_faq" class="btn btn-dark mt-2">Save Changes</button>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = "flex";
}
function closeModal(id) {
    document.getElementById(id).style.display = "none";
}
function openEditModal(id, category, question, answer) {
    document.getElementById("edit-id").value = id;
    document.getElementById("edit-category").value = category;
    document.getElementById("edit-question").value = question;
    document.getElementById("edit-answer").value = answer;
    openModal("editModal");
}
</script>
</body>
</html>
<?php 
    } else { header("Location: ../login.php"); exit; }
} else { header("Location: ../login.php"); exit; }
?>
