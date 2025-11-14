<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='examiner') { header('Location: index.php'); exit; }
$exam_id = intval($_GET['exam_id'] ?? 0);
if($_SERVER['REQUEST_METHOD']=='POST'){
$qtxt = mysqli_real_escape_string($conn,$_POST['question_text']);
$a = mysqli_real_escape_string($conn,$_POST['option_a']);
$b = mysqli_real_escape_string($conn,$_POST['option_b']);
$c = mysqli_real_escape_string($conn,$_POST['option_c']);
$d = mysqli_real_escape_string($conn,$_POST['option_d']);
$correct = $_POST['correct'];
$marks = intval($_POST['marks']);
$stmt = mysqli_prepare($conn, "INSERT INTO questions (exam_id,question_text,option_a,option_b,option_c,option_d,correct,marks) VALUES (?,?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt,'issssssi',$exam_id,$qtxt,$a,$b,$c,$d,$correct,$marks);
mysqli_stmt_execute($stmt);
}
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id=$exam_id");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Questions</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h3>Add Questions</h3>
<form method="post">
<textarea name="question_text" placeholder="Question text" required></textarea>
<input name="option_a" placeholder="Option A" required>
<input name="option_b" placeholder="Option B" required>
<input name="option_c" placeholder="Option C">
<input name="option_d" placeholder="Option D">
<label>Correct (a/b/c/d)</label>
<input name="correct" required>
<label>Marks</label>
<input name="marks" value="1">
<button>Add Question</button>
</form>


<h4>Existing Questions</h4>
<ul>
<?php while($qq = mysqli_fetch_assoc($questions)): ?>
<li><?=esc($qq['question_text'])?> (Correct: <?=esc($qq['correct'])?>)</li>
<?php endwhile; ?>
</ul>
<p><a href="examiner_dashboard.php">Back</a></p>
</div>
</body>
</html>