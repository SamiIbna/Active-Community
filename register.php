<?php
session_start();
include 'dbutils.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $photoName = $_FILES['photo']['name'] ?? '';
    if ($password !== $confirm) {
        echo "Passwords do not match.";
        exit;
    }
    $photoPath = 'uploads/' . basename($photoName);
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath)) {
        echo "Photo upload failed.";
        exit;
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, role, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $firstname, $lastname, $email, $hashedPassword, $role, $photoPath);
    if ($stmt->execute()) {
        $_SESSION['loggedin'] = true;
        $_SESSION['firstname'] = $firstname;
        $_SESSION['lastname'] = $lastname;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
        $_SESSION['photo'] = $photoPath;
        header("Location: profile.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
