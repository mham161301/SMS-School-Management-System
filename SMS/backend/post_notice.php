<?php
// backend/post_notice.php
session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Only POST']); exit; }

require_once 'db_connect.php';

// Simple auth check (optional)
$role = $_SESSION['role'] ?? null;
if (!$role || $role !== 'principal') {
    http_response_code(403);
    echo json_encode(['error'=>'Unauthorized']);
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$target = $_POST['target'] ?? '';

if (!$title || !$description || !$target) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing fields']);
    exit;
}

$created_by = $_SESSION['user_id'] ?? null;
$stmt = $conn->prepare("INSERT INTO notices (title, description, target, created_by) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $description, $target, $created_by);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'notice_id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => $conn->error]);
}
$stmt->close();
?>
