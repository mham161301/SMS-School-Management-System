<?php
// backend/upload_assignment.php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Only POST']); exit; }
require_once 'db_connect.php';

// Basic auth: ensure a teacher
$role = $_SESSION['role'] ?? null;
if (!$role || $role !== 'teacher') {
    http_response_code(403); echo json_encode(['error'=>'Unauthorized']); exit;
}

$title = trim($_POST['title'] ?? '');
$desc = trim($_POST['description'] ?? '');
$due = $_POST['due_date'] ?? null;

if (!$title) { http_response_code(400); echo json_encode(['error'=>'Title required']); exit; }

// handle file upload
$uploadDir = __DIR__ . '/uploads/assignments/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$file_path = null;
if (!empty($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['assignment_file']['tmp_name'];
    $orig = basename($_FILES['assignment_file']['name']);
    $ext = pathinfo($orig, PATHINFO_EXTENSION);
    $safe = time() . "_" . preg_replace("/[^a-zA-Z0-9_\-\.]/", "_", $orig);
    $dest = $uploadDir . $safe;
    if (move_uploaded_file($tmp, $dest)) {
        $file_path = 'backend/uploads/assignments/' . $safe; // relative path for serving
    }
}

$teacher_id = $_SESSION['user_id'] ?? null;
$stmt = $conn->prepare("INSERT INTO assignments (title, description, due_date, file_path, teacher_id) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $title, $desc, $due, $file_path, $teacher_id);
if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'assignment_id'=>$stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error'=>$conn->error]);
}
$stmt->close();
?>
