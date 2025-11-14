<?php
require 'functions.php';
require_login();
$user = get_user();

$exam_id = intval($_GET['exam_id'] ?? 0);

// Only examiners/admins can view results
if ($user['role'] != 'admin' && $user['role'] != 'examiner') {
    header('Location: index.php');
    exit;
}

// Get exam details
$exam_query = mysqli_query($conn, "SELECT * FROM exams WHERE id=$exam_id");
$exam = mysqli_fetch_assoc($exam_query);

// Get results
$res = mysqli_query($conn, "
    SELECT r.*, u.name AS student_name, e.title 
    FROM results r 
    JOIN users u ON r.student_id = u.id 
    JOIN exams e ON r.exam_id = e.id
    WHERE r.exam_id = $exam_id 
    ORDER BY r.submitted_at DESC
");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exam Results</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
<div class="container">

    <h2>Examiner Dashboard</h2>

    <h3>Results for: <?= esc($exam['title']) ?></h3>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Score</th>
            <th>Total Marks</th>
            <th>Submitted At</th>
        </tr>

        <?php while ($r = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= esc($r['student_name']) ?></td>
            <td><?= esc($r['score']) ?></td>
            <td><?= esc($r['total_marks']) ?></td>
            <td><?= esc($r['submitted_at']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p>
        <a href="examiner_dashboard.php" class="btn-back">Back to Dashboard</a>
    </p>

</div>
</body>
</html>
