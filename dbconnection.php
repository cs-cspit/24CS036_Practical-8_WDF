<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "prac_8"; // no spaces

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
