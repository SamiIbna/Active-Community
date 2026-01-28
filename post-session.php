<?php
include 'dbutils.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $location = $_POST["location"];
    $distance = $_POST["distance"];
    $grading = $_POST["grading"];

    if (!$title || !$date || !$time || !$location || !$grading) {
        die("All fields are required.");
    }

    $stmt = $conn->prepare("INSERT INTO sessions (title, date, time, location, distance, grading) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $date, $time, $location, $distance, $grading);

    if ($stmt->execute()) {
        echo "Session posted successfully. <a href='leader.php'>Back to Leader Panel</a>";
    } else {
        echo "Error posting session: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
