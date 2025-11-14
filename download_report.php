<?php
require 'functions.php';
require_login();
$user = get_user();

if ($user['role'] != 'examiner' && $user['role'] != 'admin') {
    exit("Not authorized");
}

// Set download headers
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=exam_report.csv");
header("Pragma: no-cache");
header("Expires: 0");

// Output CSV
$output = fopen("php://output", "w");

// Titles
fputcsv($output, ["Student Name", "Test Title", "Score", "Total Marks"]);

// Fetch results
$res = mysqli_query($conn, "
    SELECT u.name AS student, e.title AS test_name, r.score, r.total_marks
    FROM results r
    JOIN users u ON r.student_id = u.id
    JOIN exams e ON r.exam_id = e.id
    ORDER BY u.name ASC, e.id ASC
");

while ($r = mysqli_fetch_assoc($res)) {
    fputcsv($output, [
        $r['student'],
        $r['test_name'],
        $r['score'],
        $r['total_marks']
    ]);
}

fclose($output);
exit;
