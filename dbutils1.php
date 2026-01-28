<?php

function connect() {
    $username = 'root';
    $password = '';
    $mysqlhost = 'localhost';
    $dbname = 'developingapplication';

    try {
        $connection = new PDO("mysql:host=$mysqlhost;dbname=$dbname;charset=utf8", $username, $password);
        // Make errors throw exceptions
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connection;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

function htmlTable($conn, $table) {
    $sql = "DESCRIBE `$table`";
    $stmt = $conn->query($sql);
    
    print "<table border='1'>"; // Fixed table tag
    print "<tr>";
    
    foreach ($stmt as $v) {
        print "<th>" . htmlspecialchars($v['Field']) . "</th>";
    }
    
    print "</tr>";

    $sql = "SELECT * FROM `$table`";
    $stmt = $conn->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Corrected fetching

    foreach ($results as $row) {
        print "<tr>";
        foreach ($row as $v) {
            print "<td>" . htmlspecialchars($v) . "</td>";
        }
        print "</tr>";
    }

    print "</table>";  
}

?>
