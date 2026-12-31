<?php
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "resident_database";

$mysqli = mysqli_connect($hostname, $username, $password, $dbname);
if (!$mysqli) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($mysqli, "utf8mb4");
?>
