<?php
include 'dbutils.php';

header('Content-Type: application/json');

$result = $conn->query("SELECT firstname, lastname, email, photo FROM users WHERE role = 'instructor'");

$instructors = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $instructors[] = $row;
    }
    echo json_encode($instructors);
} else {
    echo json_encode([]);
}
$conn->close();
?>
