<?php
// backend/upload_submission.php
session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Only POST']); exit; }
require_once 'db_connect.php';

$student_role = $_SESSION['role'] ?? null;
if (!$student_role || $student_role !== 'student') {
    http_response_code(403); echo json_encode(['error'=>'Unauthorized']); exit;
}

$assignment_id = intval($_POST['assignment_id'] ?? 0);
$description = trim($_POST['description'] ?? '');
$student_id = $_SESSION['user_id'] ?? null;

if (!$assignment_id || !$student_id) { http_response_code(400); echo json_encode(['error'=>'Missing assignment_id or auth']); exit; }

$uploadDir = __DIR__ . '/uploads/submissions/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$file_path = null;
if (!empty($_FILES['submission_file']) && $_FILES['submission_file']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['submission_file']['tmp_name'];
    $orig = basename($_FILES['submission_file']['name']);
    $safe = time() . "_" . preg_replace("/[^a-zA-Z0-9_\-\.]/", "_", $orig);
    $dest = $uploadDir . $safe;
    if (move_uploaded_file($tmp, $dest)) {
        $file_path = 'backend/uploads/submissions/' . $safe;
    }
}

$stmt = $conn->prepare("INSERT INTO submissions (assignment_id, student_id, file_path, description) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $assignment_id, $student_id, $file_path, $description);
if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'submission_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error'=>$conn->error]);
}
$stmt->close();
?>
