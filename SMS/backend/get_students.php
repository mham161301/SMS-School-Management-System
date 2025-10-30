<?php
// backend/get_students.php
header('Content-Type: application/json');
require_once 'db_connect.php';

$res = $conn->query("SELECT id, name, roll_no, address, email, contact FROM students ORDER BY name ASC");
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
?>
