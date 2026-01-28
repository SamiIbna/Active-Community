<?php
include 'dbutils.php';

header('Content-Type: application/json');

if (!isset($_GET['email'])) {
  echo json_encode([]);
  exit;
}

$email = $_GET['email'];

$sql = "
SELECT 
  session_location AS location,
  session_date AS date,
  session_time AS time,
  instructor,
  session_id
FROM bookings
WHERE user_email = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
  // You can add a dummy title if needed since 'title' is not in bookings
  $row['title'] = "Session #" . $row['session_id']; 
  $bookings[] = $row;
}

echo json_encode($bookings);

$stmt->close();
$conn->close();
?>
