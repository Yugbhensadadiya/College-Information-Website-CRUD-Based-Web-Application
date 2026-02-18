<?php
// include DB connection
include __DIR__ . "/../../../config/db.php";

// Query all admission records
$sql = "SELECT * FROM admission_page";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Create/overwrite the text file
    $file = __DIR__ . "/admission_export.txt";
    $handle = fopen($file, "w");

    while ($row = $result->fetch_assoc()) {
        $data = "Name: " . $row['fnm_ad'] . 
                " | DOB: " . $row['birthdate_ad'] . 
                " | Email: " . $row['email_ad'] . 
                " | Password: " . $row['pass_ad'] . 
                " | Phone: " . $row['phone_ad'] . 
                " | Course: " . $row['course_ad'] . 
                " | Merit Rank: " . $row['maritrank_ad'] . 
                " | Message: " . $row['admsg_ad'] . PHP_EOL;

        fwrite($handle, $data);
    }

    fclose($handle);

    echo "<h2>Data exported successfully!</h2>";
    echo "<a href='admission_export.txt' download>Download TXT File</a><br><br>";
    echo "<a href='/project webdev/homepage.html'>Go to Home Page</a>";
} else {
    echo "No records found in the database!";
}

$conn->close();
?>
