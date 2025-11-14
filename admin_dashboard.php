<?php
require 'functions.php';
require_login();
$user = get_user();
if($user['role']!='admin') { header('Location: index.php'); exit; }


// simple lists
$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
$examiners = mysqli_query($conn, "SELECT * FROM users WHERE role='examiner'");
$exams = mysqli_query($conn, "SELECT e.*, s.name as subject_name, u.name as examiner_name FROM exams e LEFT JOIN subjects s ON e.subject_id=s.id LEFT JOIN users u ON e.examiner_id=u.id ORDER BY e.created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>Admin Dashboard</h2>
<p>Welcome, <?=esc($user['name'])?> — <a href="logout.php">Logout</a></p>


<h3>Manage Subjects</h3>
<form method="post" action="manage_subject.php">
<input name="subject_name" placeholder="New subject">
<button type="submit">Add Subject</button>
</form>


<h3>Exams</h3>
<table>
<tr><th>Title</th><th>Subject</th><th>Examiner</th><th>Actions</th></tr>
<?php while($row=mysqli_fetch_assoc($exams)): ?>
<tr>
<td><?=esc($row['title'])?></td>
<td><?=esc($row['subject_name'])?></td>
<td><?=esc($row['examiner_name'])?></td>
<td><a href="view_results.php?exam_id=<?=$row['id']?>">View Results</a></td>
</tr>
<?php endwhile; ?>
</table>


<h3>Users</h3>
</html>