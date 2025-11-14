<?php
require 'functions.php'; require_login(); $user = get_user();
if($user['role']!='examiner') { header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
$title = mysqli_real_escape_string($conn,$_POST['title']);
$subject_id = intval($_POST['subject_id']);
$start = $_POST['start_time']?:null;
$end = $_POST['end_time']?:null;
$duration = intval($_POST['duration_minutes']);
$stmt = mysqli_prepare($conn, "INSERT INTO exams (title,subject_id,examiner_id,start_time,end_time,duration_minutes) VALUES (?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt,'sisssi',$title,$subject_id,$user['id'],$start,$end,$duration);
mysqli_stmt_execute($stmt);
}
header('Location: examiner_dashboard.php');