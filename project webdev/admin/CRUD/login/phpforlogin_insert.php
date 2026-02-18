<?php
include __DIR__ . "/../../../config/db.php";
if (isset($_POST['submit'])) {
    $usernameORemail_lg = $_POST['usernameORemail'];
    $password_lg = $_POST['password'];

    $sql = "INSERT INTO `login page` (`usernameORemail_lg`, `password_lg`) 
            VALUES ('$usernameORemail_lg', '$password_lg')";

    if ($conn->query($sql) === TRUE) {
        header("Location: /project_webdev/homepage.html");
        // echo "Data inserted successfully <br>";
        // echo "Name : " . $usernameORemail_lg . "<br>";
        // echo "Password : " . $password_lg . "<br>";
        exit(); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
