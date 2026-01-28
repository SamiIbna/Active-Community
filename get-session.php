<?php
include 'dbutils.php';
header('Content-Type: application/json');

$sessions = [];
$instructors = [];

// Fetch all sessions posted by the leader
$sQuery = "SELECT id, title, date, location FROM sessions ORDER BY date ASC";
$sResult = $conn->query($sQuery);
if ($sResult && $sResult->num_rows > 0) {
  while ($row = $sResult->fetch_assoc()) {
    $sessions[] = $row;
  }
}

// Fetch all approved instructors
$iQuery = "SELECT id, firstname, lastname FROM users WHERE role = 'instructor'";
$iResult = $conn->query($iQuery);
if ($iResult && $iResult->num_rows > 0) {
  while ($row = $iResult->fetch_assoc()) {
    $instructors[] = $row;
  }
}

echo json_encode([
  "sessions" => $sessions,
  "instructors" => $instructors
]);

$conn->close();
?>
