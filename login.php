<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
$email = mysqli_real_escape_string($conn, $_POST['email']);
$pwd = $_POST['password'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE email='".$email."'");
if($user = mysqli_fetch_assoc($res)){
if(password_verify($pwd, $user['password'])){
$_SESSION['user_id'] = $user['id'];
// redirect by role
if($user['role']=='admin') header('Location: admin_dashboard.php');
elseif($user['role']=='examiner') header('Location: examiner_dashboard.php');
else header('Location: student_dashboard.php');
exit;
} else $error = 'Invalid credentials';
} else $error = 'Invalid credentials';
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>Login</h2>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars(error, ENT_QUOTES, 'UTF-8').'</p>'; ?>
<?php if(isset($_GET['registered'])) echo '<p class="success">Registration successful. Please login.</p>'; ?>
<form method="post">
<label>Email</label>
<input name="email" type="email" required>
<label>Password</label>
<input name="password" type="password" required>
<button type="submit">Login</button>
</form>
<br>
<button><a href="register.php"style="color: white;">Register</a></button>
</div>
</body>
</html>