<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Logged Out - Active Communities</title>
  <script>
    localStorage.clear();
    window.location.href = 'index.html';
  </script>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      padding: 100px;
    }
    a {
      color: #007BFF;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <noscript>
    <h2>You have been logged out.</h2>
    <p><a href="index.html">Return to Home Page</a></p>
  </noscript>
</body>
</html>
