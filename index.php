<?php
require 'config.php';
if(isset($_SESSION['user_id'])){
// redirect by role
$q = mysqli_query($conn, "SELECT role FROM users WHERE id=".intval($_SESSION['user_id']));
$r = mysqli_fetch_assoc($q);
if($r['role']=='admin') header('Location: admin_dashboard.php');
if($r['role']=='examiner') header('Location: examiner_dashboard.php');
if($r['role']=='student') header('Location: student_dashboard.php');
exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Online Exam System</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Welcome to an Online Examination System</h1>
<div class="card">
<a class="btn" href="register.php">Register</a>
<a class="btn" href="login.php">Login</a>
</div>
</div>
</body>
</html>
