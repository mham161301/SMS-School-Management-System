<?php
// backend/get_submissions.php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Optionally filter by assignment_id ?assignment_id=#
$assignment_id = isset($_GET['assignment_id']) ? intval($_GET['assignment_id']) : 0;

$sql = "SELECT s.id, s.assignment_id, s.student_id, s.file_path, s.description, s.submitted_at, st.name AS student_name
        FROM submissions s
        LEFT JOIN students st ON st.id = s.student_id";
if ($assignment_id) {
    $sql .= " WHERE s.assignment_id = " . $assignment_id;
}
$sql .= " ORDER BY s.submitted_at DESC";

$res = $conn->query($sql);
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
?>
