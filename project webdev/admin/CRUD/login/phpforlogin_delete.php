<?php

include __DIR__ . "/../../../config/db.php";

// Check if ID is passed in URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convert to integer for safety

    // SQL to delete record
    $sql ="DELETE FROM `login page` WHERE id_lg = $id";


    if (mysqli_query($conn,$sql)) {
        echo "Record deleted successfully.";
        // Redirect back to list page after delete
        header("Location: phpforlogin_read.php");  // change `show_users.php` to your table listing page
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID provided.";
}

$conn->close();
?>
