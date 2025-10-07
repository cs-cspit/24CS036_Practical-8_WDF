<?php
include 'dbconnection.php'; // make sure this file connects to prac_8

$title = $_POST['title'];
$date = $_POST['date'];
$location = $_POST['location'];

$sql = "INSERT INTO events (title, date, location) VALUES ('$title', '$date', '$location')";

if ($conn->query($sql) === TRUE) {
    echo "Event added successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
