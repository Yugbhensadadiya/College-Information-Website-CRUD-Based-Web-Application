<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charusat_project";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed ! : " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $usernameORemail_lg = $_POST['usernameORemail'];
    $password_lg = $_POST['password'];

    $sql = "INSERT INTO `login page` (`usernameORemail_lg`, `password_lg`) 
            VALUES ('$usernameORemail_lg','$password_lg')";

    if ($conn->query($sql) === TRUE) {
        header("Location: homepage.html");
        exit(); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
