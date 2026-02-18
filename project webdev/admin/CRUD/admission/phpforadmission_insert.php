<?php
include __DIR__ . "/../../../config/db.php";


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email= $_POST['email'];
    $password= $_POST['password'];
    $phone= $_POST['phone'];
    $course= $_POST['course'];
    $maritrank= $_POST['maritrank'];
    $additionalmsg= $_POST['message'];

    $sql = "INSERT INTO `admission_page` (`fnm_ad`, `birthdate_ad`, `email_ad`, `pass_ad`, `phone_ad`, `course_ad`, `maritrank_ad`, `admsg_ad`) VALUES ('$name', '$dob', '$email', '$password', '$phone', '$course', '$maritrank', '$additionalmsg ')";

    if ($conn->query($sql) === TRUE) {
        header("Location: /project%20webdev/index.html");
        exit(); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
