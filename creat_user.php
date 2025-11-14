<?php
require 'functions.php';
require_login();
$user = get_user();
if($user['role']!='admin') { header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$pwd = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = in_array($_POST['role'], ['student','examiner','admin'])?$_POST['role']:'student';
$stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt,'ssss',$name,$email,$pwd,$role);
mysqli_stmt_execute($stmt);
header('Location: admin_dashboard.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Create User</title><link rel="stylesheet" href="styles.css"></head>
<body><div class="container">
<h3>Create User</h3>
<form method="post">
<label>Name</label><input name="name" required>
<label>Email</label><input name="email" type="email" required>
<label>Password</label><input name="password" type="password" required>
<label>Role</label>
<select name="role"><option>student</option><option>examiner</option><option>admin</option></select>
<button>Create</button>
</form>
</div>
</body>
</html>