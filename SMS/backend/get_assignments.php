<?php
// backend/get_assignments.php
header('Content-Type: application/json');
require_once 'db_connect.php';

$res = $conn->query("SELECT a.id, a.title, a.description, a.due_date, a.file_path, t.name AS teacher_name, a.created_at
                     FROM assignments a
                     LEFT JOIN teachers t ON t.id = a.teacher_id
                     ORDER BY a.created_at DESC");
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
?>
