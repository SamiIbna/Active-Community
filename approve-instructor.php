<?php
include 'dbutils.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
    $action = $_POST["action"] ?? '';
    if ($id <= 0 || !in_array($action, ['approve', 'reject'])) {
        echo "Invalid input.";
        exit;
    }
    $status = ($action === "approve") ? "approved" : "rejected";
    $stmt = $conn->prepare("UPDATE instructor_applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    if ($action === "approve") {
        $res = $conn->prepare("SELECT firstname, lastname, email, password, file FROM instructor_applications WHERE id = ?");
        $res->bind_param("i", $id);
        $res->execute();
        $res->bind_result($first, $last, $email, $pass, $photo);
        if (!$res->fetch()) {
            echo "Instructor application not found.";
            $res->close();
            $conn->close();
            exit;
        }
        $res->close();
        $insert = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, role, photo) VALUES (?, ?, ?, ?, 'instructor', ?)");
        $insert->bind_param("sssss", $first, $last, $email, $pass, $photo);
        $insert->execute();
        $insert->close();
    }
    echo "Instructor has been $status. <a href='leader.php'>Return</a>";
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
