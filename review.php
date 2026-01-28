<?php
include 'dbutils.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST['email'] ?? '';
  $name = $_POST['name'] ?? '';
  $session = $_POST['session'] ?? '';
  $rating = $_POST['rating'] ?? '';
  $comments = $_POST['comments'] ?? '';

  if (!$email || !$name || !$session || !$rating || !$comments) {
    die("All fields are required.");
  }

  $stmt = $conn->prepare("INSERT INTO reviews (name, email, session, rating, comments) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssis", $name, $email, $session, $rating, $comments);

  if ($stmt->execute()) {
    echo "Review submitted successfully. <a href='index.html'>Return to Home</a>";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
} else {
  echo "Invalid request.";
}
?>
