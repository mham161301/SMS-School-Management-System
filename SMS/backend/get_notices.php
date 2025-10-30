<?php
// backend/get_notices.php
header('Content-Type: application/json');
require_once 'db_connect.php';

$res = $conn->query("SELECT id, title, description, target, created_at FROM notices ORDER BY created_at DESC");
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
?>
