
<?php
require 'functions.php';
require_login();
$user = get_user();
if($user['role']!='admin') { header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
$name = mysqli_real_escape_string($conn, $_POST['subject_name']);
if($name){ mysqli_query($conn, "INSERT INTO subjects (name) VALUES ('".$name."')"); }
}
header('Location: admin_dashboard.php');