<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='student') { header('Location: index.php'); exit; }
$exam_id = intval($_GET['exam_id'] ?? 0);
$exam_res = mysqli_query($conn, "SELECT * FROM exams WHERE id=$exam_id");
$exam = mysqli_fetch_assoc($exam_res);
if(!$exam) { echo 'Exam not found'; exit; }
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id=$exam_id");
$total_marks = 0; while($q=mysqli_fetch_assoc($questions)) $total_marks += intval($q['marks']);
// reload questions
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id=$exam_id");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><title>Take Exam</title>
<link rel="stylesheet" href="styles.css">
<script>
function confirmSubmit(){ return confirm('Submit exam?'); }
</script>
</head>
<body>
<div class="container">
<h3><?=esc($exam['title'])?></h3>
<form method="post" action="submit_exam.php" onsubmit="return confirmSubmit();">
<input type="hidden" name="exam_id" value="<?=$exam_id?>">
<?php $i=1; while($q=mysqli_fetch_assoc($questions)): ?>
<div class="question">
<p><strong>Q<?=$i?>.</strong> <?=esc($q['question_text'])?> (Marks: <?=esc($q['marks'])?>)</p>
<label><input type="radio" name="ans[<?=$q['id']?>]" value="a"> <?=esc($q['option_a'])?></label><br>
<label><input type="radio" name="ans[<?=$q['id']?>]" value="b"> <?=esc($q['option_b'])?></label><br>
<?php if($q['option_c']): ?><label><input type="radio" name="ans[<?=$q['id']?>]" value="c"> <?=esc($q['option_c'])?></label><br><?php endif; ?>
<?php if($q['option_d']): ?><label><input type="radio" name="ans[<?=$q['id']?>]" value="d"> <?=esc($q['option_d'])?></label><br><?php endif; ?>
</div>
<?php $i++; endwhile; ?>
<button type="submit">Submit Exam</button>
</form>
</div>

</body>
</html>