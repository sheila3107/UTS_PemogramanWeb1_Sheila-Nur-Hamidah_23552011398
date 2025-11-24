<?php
// connection.php
$host = "localhost";
$user = "root";
$pass = ""; // ubah kalau punya password
$db   = "uts_sweetserenade";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_errno) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
