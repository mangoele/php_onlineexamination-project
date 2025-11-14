<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='student') { header('Location: index.php'); exit; }


// show available exams (simple filter by time)
$now = date('Y-m-d H:i:s');
$exams = mysqli_query($conn, "SELECT e.*, s.name as subject_name FROM exams e LEFT JOIN subjects s ON e.subject_id=s.id WHERE (e.start_time IS NULL OR e.start_time<='$now') AND (e.end_time IS NULL OR e.end_time>='$now') ORDER BY e.start_time ASC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Student Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>Student Dashboard</h2>
<p>Welcome, <?=esc($user['name'])?> — <a href="logout.php">Logout</a></p>


<h3>Available Exams</h3>
<ul>
<?php while($ex=mysqli_fetch_assoc($exams)): ?>
<li><?=esc($ex['title'])?> (<?=esc($ex['subject_name'])?>) — <a href="take_exam.php?exam_id=<?=$ex['id']?>">Start</a></li>
<?php endwhile; ?>
</ul>


<h3>Your Results</h3>
<?php $res = mysqli_query($conn, "SELECT r.*, e.title FROM results r JOIN exams e ON r.exam_id=e.id WHERE r.student_id=".intval($user['id'])); ?>
<ul>
<?php while($rr = mysqli_fetch_assoc($res)): ?>
<li><?=esc($rr['title'])?> — Score: <?=esc($rr['score'])?> / <?=esc($rr['total_marks'])?> (<?=esc($rr['submitted_at'])?>)</li>
<?php endwhile; ?>
</ul>
</div>
</body>
</html>