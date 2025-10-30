<?php
// backend/db_connect.php
// Single place to change DB credentials

$DB_HOST = "localhost";
$DB_USER = "root";       // XAMPP default
$DB_PASS = "";           // XAMPP default (empty)
$DB_NAME = "sms_system";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["error" => "DB connect failed: " . $conn->connect_error]));
}

// Set charset
$conn->set_charset("utf8mb4");
?>
