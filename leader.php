<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leader Dashboard - Active Communities</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <div class="home-icon">
      <a href="index.html">
        <img src="https://img.icons8.com/ios-glyphs/90/000000/home--v1.png" alt="Home" />
      </a>
    </div>
    <h1>Leader Dashboard</h1>
  </header>

  <section class="welcome">
    <h2>Approve Instructors</h2>
  </section>

  <main class="main-container">
    <div class="content-container">
      <?php
      include 'dbutils.php';
      $sql = "SELECT * FROM instructor_applications WHERE status = 'pending'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Qualification</th>
                  <th>DOB</th>
                  <th>Action</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['firstname']} {$row['lastname']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['qualification']}</td>
                  <td>{$row['dob']}</td>
                  <td>
                    <form method='POST' action='approve-instructor.php' style='display:inline;'>
                      <input type='hidden' name='id' value='{$row['id']}'>
                      <input type='hidden' name='action' value='approve'>
                      <button type='submit'>Approve</button>
                    </form>
                    <form method='POST' action='approve-instructor.php' style='display:inline;'>
                      <input type='hidden' name='id' value='{$row['id']}'>
                      <input type='hidden' name='action' value='reject'>
                      <button type='submit' class='reject-button'>Reject</button>
                    </form>
                  </td>
                </tr>";
        }
        echo "</table>";
      } else {
        echo "<p>No pending applications.</p>";
      }
      $conn->close();
      ?>
    </div>
  </main>

  <section class="welcome">
    <h2>Post New Session</h2>
  </section>

  <main class="main-container">
    <div class="content-container">
      <form action="post-session.php" method="POST">
        <label>Title:<br><input type="text" name="title" required></label><br><br>
        <label>Date:<br><input type="date" name="date" required></label><br><br>
        <label>Time:<br><input type="time" name="time" required></label><br><br>
        <label>Location:<br><input type="text" name="location" required></label><br><br>
        <label>Distance (km):<br><input type="number" name="distance" required></label><br><br>
        <label>Description:<br><textarea name="description" rows="3" required></textarea></label><br><br>
        <label>Grading:<br>
          <select name="grading" required>
            <option value="short">Short</option>
            <option value="medium">Medium</option>
            <option value="long">Long</option>
          </select>
        </label><br><br>
        <button type="submit">Post Session</button>
      </form>
    </div>
  </main>

  <footer>
    <p>This website is for educational purposes only.</p>
  </footer>
</body>
</html>
