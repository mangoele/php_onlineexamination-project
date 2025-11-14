<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='examiner') { header('Location: index.php'); exit; }



$subjects = mysqli_query($conn, "SELECT * FROM subjects");
$my_exams = mysqli_query($conn, "SELECT * FROM exams WHERE examiner_id=".intval($user['id'])." ORDER BY created_at DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Examiner Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>Examiner Dashboard</h2>
<p>Welcome, <?=esc($user['name'])?> — <a href="logout.php">Logout</a></p>


<h3>Create Exam</h3>
<form method="post" action="create_exam.php">
<label>Title</label><input name="title" required>
<label>Subject</label>
<select name="subject_id">
<?php while($s=mysqli_fetch_assoc($subjects)): ?>
<option value="<?=$s['id']?>"><?=esc($s['name'])?></option>
<?php endwhile; ?>
</select>
<label>Start (YYYY-MM-DD HH:MM)</label>
<input name="start_time">
<label>End (YYYY-MM-DD HH:MM)</label>
<input name="end_time">
<label>Duration (minutes)</label>
<input name="duration_minutes" value="30">
<button>Create Exam</button>
</form>


<h3>Your Exams</h3>
<ul>
<?php while($ex = mysqli_fetch_assoc($my_exams)): ?>
<li><?=esc($ex['title'])?>    <a href="add_question.php?exam_id=<?=$ex['id']?>">Add Questions</a>    <a href="view_results.php?exam_id=<?=$ex['id']?>">View Results</a></li>
<?php endwhile; ?>
</ul>
</div>
</body>
</html>