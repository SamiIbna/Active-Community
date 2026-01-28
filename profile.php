<?php
session_start();
if (!isset($_SESSION['loggedin']) || !in_array($_SESSION['role'], ['user', 'instructor', 'leader'])) {
    header("Location: login.html");
    exit;
}

$fullname = htmlspecialchars($_SESSION['firstname'] . " " . $_SESSION['lastname']);
$email = htmlspecialchars($_SESSION['email']);
$role = htmlspecialchars($_SESSION['role']);
$photo = htmlspecialchars($_SESSION['photo']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo ucfirst($role); ?> Profile - Active Communities</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <div class="home-icon">
      <a href="index.html">
        <img src="https://img.icons8.com/ios-glyphs/90/000000/home--v1.png" alt="Home" />
      </a>
    </div>
    <h1>Welcome, <?php echo $fullname; ?></h1>
    <p>This is your <?php echo $role; ?> profile page.</p>
  </header>

  <main class="main-container">
    <nav class="menu">
      <h3>Navigation</h3>
      <ul>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="index.html">Home</a></li>
        <?php if ($role === 'user'): ?>
          <li><a href="book-session.html">Book Session</a></li>
          <li><a href="view-booking.html">View Bookings</a></li>
          <li><a href="review.html">Submit Review</a></li>
          <li><a href="instructor.html">Instructors</a></li>
        <?php elseif ($role === 'instructor'): ?>
          <li><a href="view-booking.html">My Session Bookings</a></li>
        <?php elseif ($role === 'leader'): ?>
          <li><a href="approve-instructor.php">Approve Applications</a></li>
          <li><a href="post-session.php">Post Session</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <div class="content-container">
      <img src="uploads/<?php echo $photo; ?>" alt="Profile Photo" width="120" height="120">
      <p><strong>Email:</strong> <?php echo $email; ?></p>
      <p><strong>Role:</strong> <?php echo $role; ?></p>
    </div>
  </main>

  <footer>
    <p>This website is for educational purposes only.</p>
  </footer>

  <!-- ✅ Sync session values into both localStorage & sessionStorage -->
  <script>
    const email = "<?php echo $_SESSION['email']; ?>";
    const role = "<?php echo $_SESSION['role']; ?>";
    const name = "<?php echo $_SESSION['firstname'] . ' ' . $_SESSION['lastname']; ?>";

    localStorage.setItem("email", email);
    localStorage.setItem("role", role);
    localStorage.setItem("name", name);

    sessionStorage.setItem("email", email);
    sessionStorage.setItem("role", role);
    sessionStorage.setItem("name", name);
  </script>
</body>
</html>
