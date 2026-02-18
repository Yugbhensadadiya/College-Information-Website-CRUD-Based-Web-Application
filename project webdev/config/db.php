<?php
// $servername = "sql100.infinityfree.com";
// $username = "	if0_40112687";
// $password = "z1khI5zsCsudQFc";
// $dbname = "if0_40112687_charusat_project";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charusat_project";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed! : " . $conn->connect_error);
}
?>
<!-- // filepath: c:\xampp\htdocs\project webdev\config\db.php -->