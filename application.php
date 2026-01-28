<?php
include 'dbutils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $email = $_POST['email'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $status = 'pending';

    if ($password !== $confirm_password) {
        echo "Passwords do not match.";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $filename = null;
    if (!empty($_FILES['file']['name'])) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['file']['name']);
        $uploadPath = $uploadDir . $filename;
        move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath);
    }

    $stmt = $conn->prepare("INSERT INTO instructor_applications 
        (firstname, lastname, email, dob, qualification, experience, password, file, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $firstname, $lastname, $email, $dob, $qualification, $experience, $hashedPassword, $filename, $status);

    if ($stmt->execute()) {
        echo "Application submitted. You will be contacted after review.<br><a href='index.html'>Back to Homepage</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
