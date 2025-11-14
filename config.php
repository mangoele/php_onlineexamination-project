<?php
// config.php — DB connection
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'online_exam';


$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
die('DB connection error: ' . mysqli_connect_error());
}


session_start();
?>