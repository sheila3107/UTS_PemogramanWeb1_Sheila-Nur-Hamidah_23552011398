<?php
// db.php
$host = 'localhost';
$db   = 'uts_sweetserenade';
$user = 'root';
$pass = ''; // isi sesuai config lokalmu

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>
