<?php
require 'functions.php';
require_login();
$user = get_user();

// Only examiner/admin allowed
if ($user['role'] != 'examiner' && $user['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Fetch all tests (limit 4 if needed)
$tests = mysqli_query($conn, "
    SELECT id, title 
    FROM exams 
    ORDER BY id ASC
    LIMIT 4
");

// Fetch all students
$students = mysqli_query($conn, "
    SELECT id, name 
    FROM users 
    WHERE role = 'student'
    ORDER BY name ASC
");

// Build student results into a lookup array
$results_lookup = [];

$results = mysqli_query($conn, "
    SELECT r.student_id, r.exam_id, r.score, r.total_marks 
    FROM results r
");

while ($r = mysqli_fetch_assoc($results)) {
    $results_lookup[$r['student_id']][$r['exam_id']] = [
        "score" => $r['score'],
        "total" => $r['total_marks']
    ];
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Examiner Report</title>
    <link rel="stylesheet" href="styles.css">
    
</head>
<body>

<div class="container">
    <h2>Examiner Report – All 4 Tests</h2>

    <p><a href="download_report.php" class="btn-back">Download Report (CSV)</a></p>

    <table>
        <tr>
            <th>Student Name</th>
            <?php while ($t = mysqli_fetch_assoc($tests)) : ?>
                <th><?= esc($t['title']) ?> (Marks)</th>
            <?php endwhile; ?>
        </tr>

        <?php mysqli_data_seek($tests, 0); ?>

        <?php while ($stu = mysqli_fetch_assoc($students)) : ?>
            <tr>
                <td><?= esc($stu['name']) ?></td>

                <?php mysqli_data_seek($tests, 0); ?>
                <?php while ($t = mysqli_fetch_assoc($tests)) : 
                    $score = $results_lookup[$stu['id']][$t['id']]['score'] ?? "-";
                    $total = $results_lookup[$stu['id']][$t['id']]['total'] ?? "-";
                ?>
                    <td><?= $score ?> / <?= $total ?></td>
                <?php endwhile; ?>
            </tr>
        <?php endwhile; ?>
    </table>

</div>
</body>
</html>
