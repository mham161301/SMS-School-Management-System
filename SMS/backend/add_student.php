<?php
// backend/add_student.php
session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Only POST']); exit; }
require_once 'db_connect.php';

// Optional: auth check: $_SESSION['role'] === 'clerk'

$name = trim($_POST['name'] ?? '');
$roll = trim($_POST['roll_no'] ?? '');
$address = trim($_POST['address'] ?? '');
$email = trim($_POST['email'] ?? '');
$contact = trim($_POST['contact'] ?? '');

if (!$name || !$roll) { http_response_code(400); echo json_encode(['error'=>'Name & roll required']); exit; }

$stmt = $conn->prepare("INSERT INTO students (name, roll_no, address, email, contact) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $roll, $address, $email, $contact);
if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'student_id'=>$stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error'=>$conn->error]);
}
$stmt->close();
?>
