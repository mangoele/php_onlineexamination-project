<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='student') { header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']!='POST') { header('Location: student_dashboard.php'); exit; }
$exam_id = intval($_POST['exam_id']);
$answers = $_POST['ans'] ?? [];
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id=$exam_id");
$score = 0; $total = 0;
while($q = mysqli_fetch_assoc($questions)){
$total += intval($q['marks']);
$qid = $q['id'];
$given = $answers[$qid] ?? '';
if($given && $given === $q['correct']){
$score += intval($q['marks']);
}
}
// store result (prevent duplicate submissions by deleting old)
mysqli_query($conn, "DELETE FROM results WHERE student_id=".intval($user['id'])." AND exam_id=$exam_id");
$stmt = mysqli_prepare($conn, "INSERT INTO results (student_id,exam_id,score,total_marks) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt,'iiii',$user['id'],$exam_id,$score,$total);
mysqli_stmt_execute($stmt);
header('Location: student_dashboard.php');