<?php
require_once 'config.php';


function is_logged_in(){
return isset($_SESSION['user_id']);
}


function require_login(){
if(!is_logged_in()){ header('Location: login.php'); exit; }
}


function get_user(){
global $conn;
if(!is_logged_in()) return null;
$id = intval($_SESSION['user_id']);
$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
return mysqli_fetch_assoc($res);
}


function esc($s){ return htmlspecialchars($s, ENT_QUOTES); }
?>