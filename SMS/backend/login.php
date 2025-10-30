<?php
// backend/login.php
session_start();
header('Content-Type: application/json');

// --- Database connection ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "school_management";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

// --- Get form data ---
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

// --- Validate input ---
//if (empty($username) || empty($password) || empty($role)) {
     //echo json_encode(["success" => false, "error" => "Missing fields"]);
     //exit;
//}

// --- Prepare SQL ---
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = ? AND password = ?");
$stmt->bind_param("sss", $username, $role, $password);
$stmt->execute();
$result = $stmt->get_result();

// --- Check result ---
// if ($result->num_rows > 0) {
//     $_SESSION['username'] = $username;
//     $_SESSION['role'] = $role;
//     echo json_encode(["success" => true, "role" => $role]);
// } else {
//     echo json_encode(["success" => false, "error" => "Invalid username, password, or role"]);
// }

$stmt->close();
$conn->close();
?>
