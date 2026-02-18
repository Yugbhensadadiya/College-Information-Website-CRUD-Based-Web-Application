<?php
// include DB connection
include __DIR__ . "/../../../config/db.php";

// Query all login records
$sql = "SELECT * FROM `login page`";   // table name has space, so use backticks
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Create/overwrite the text file
    $file = __DIR__ . "/login_export.txt";
    $handle = fopen($file, "w");

    while ($row = $result->fetch_assoc()) {
        $data = "Username/Email: " . $row['usernameORemail_lg'] . 
                " | Password: " . $row['password_lg'] . PHP_EOL;

        fwrite($handle, $data);
    }

    fclose($handle);

    echo "<h2>Login data exported successfully!</h2>";
    echo "<a href='login_export.txt' download>Download TXT File</a><br><br>";
    echo "<a href='/project webdev/homepage.html'>Go to Home Page</a>";
} else {
    echo "No login records found in the database!";
}

$conn->close();
?>
