<?php
include 'dbutils.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $session_id = $_POST["session_id"];
    $instructor_id = $_POST["instructor_id"];
    $user_email = $_POST["user_email"];

    $session_stmt = $conn->prepare("SELECT location, date, time FROM sessions WHERE id = ?");
    $session_stmt->bind_param("i", $session_id);
    $session_stmt->execute();
    $session_stmt->bind_result($location, $date, $time);
    $session_stmt->fetch();
    $session_stmt->close();


    $instructor_stmt = $conn->prepare("SELECT firstname, lastname FROM users WHERE id = ?");
    $instructor_stmt->bind_param("i", $instructor_id);
    $instructor_stmt->execute();
    $instructor_stmt->bind_result($first, $last);
    $instructor_stmt->fetch();
    $instructor_stmt->close();

    $instructor_full = $first . " " . $last;

    $stmt = $conn->prepare("INSERT INTO bookings (session_id, instructor_id, user_email, session_location, session_date, session_time, instructor) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $session_id, $instructor_id, $user_email, $location, $date, $time, $instructor_full);
    $stmt->execute();
    $stmt->close();

    echo "Booking confirmed! <a href='view-booking.html'>View Booking</a>";
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
