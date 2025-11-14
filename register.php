<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = in_array($_POST['role'], ['student','examiner']) ? $_POST['role'] : 'student';


$stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $password, $role);
if(mysqli_stmt_execute($stmt)){
header('Location: login.php?registered=1'); exit;
} else {
$error = 'Registration failed: '.mysqli_error($conn);
}
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>Register</h2>
<?php if(!empty($error)) echo '<p class="error">'.esc($error).'</p>'; ?>
<form method="post">
<label>Name</label>
<input name="name" required pla>
<label>Email</label>
<input name="email" type="email" required>
<label>Password</label>
<input name="password" type="password" required>
<label>Role</label>
<select name="role">
<option value="student">Student</option>
<option value="examiner">Examiner</option>
</select>
<button type="submit">Register</button>
</form>

<p>Already have account? </p> <button > <a href="login.php" style="color: white;">Login</a></button>
</div>
</body>
</html>