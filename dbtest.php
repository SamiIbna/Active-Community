<?php 
  require_once('dbutils.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>DB Test</title>
</head>
<body>

<?php

$conn = connect();

if ($conn) {
  print "<h1>Successfully connected!</h1>\n";
} else {
  print "<h1>Did not connect.</h1>\n";
}

$sql = "SELECT * FROM `table1`";
$stmt = $conn->query($sql);
// Get all rows in an array
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

print "<pre>\n";
print_r($results);
print "</pre>\n"; // Closing <pre> tag added

// Displaying results in a table
if (!empty($results)) {
    print "<table border='1'>\n<tr>";
    
    // Print table headers (column names)
    foreach (array_keys($results[0]) as $column) {
        print "<th>$column</th>";
    }
    
    print "</tr>\n";

    // Print table data
    foreach ($results as $row) {
        print "<tr>";
        foreach ($row as $item) {
            print "<td>$item</td>";
        }
        print "</tr>\n";
    }

    print "</table>\n";
} else {
    print "<h2>No data found in table1.</h2>";
}

?>

<style>
    table {
        border-collapse: collapse;  
        width: 100%;
        border: 1px solid black;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }
    tr:nth-of-type(odd) {
        background: #ffff99;
    }
    tr:nth-of-type(even) {
        background: #dddd88;
    }
</style>

</body>
</html>
