<?php

include __DIR__ . "/../../../config/db.php";
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Fetch existing data
    $sql = "SELECT * FROM `admission_page` WHERE id_ad = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id_ad']);
    $fnm_ad = $_POST['fnm_ad'];
    $birthdate_ad = $_POST['birthdate_ad'];
    $email_ad = $_POST['email_ad'];
    $pass_ad = $_POST['pass_ad'];
    $phone_ad = $_POST['phone_ad'];
    $course_ad = $_POST['course_ad'];
    $maritrank_ad = $_POST['maritrank_ad'];
    $admsg_ad = $_POST['admsg_ad'];

    $sql = "UPDATE `admission_page` SET fnm_ad=?, birthdate_ad=?, email_ad=?, pass_ad=?, phone_ad=?, course_ad=?, maritrank_ad=?, admsg_ad=? WHERE id_ad=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $fnm_ad, $birthdate_ad, $email_ad, $pass_ad, $phone_ad, $course_ad, $maritrank_ad, $admsg_ad, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Record updated successfully!');window.location.href='phpforadmission_read.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update details page</title>
    <link rel="stylesheet" href="/project webdev/css/phpforadmission_update.css">
</head>
<body>
    <h2>Update Admission Application</h2>
<form method="POST">
    <input type="hidden" name="id_ad" value="<?php echo htmlspecialchars($row['id_ad']); ?>">
    <label>Full Name:</label>
    <input type="text" name="fnm_ad" value="<?php echo htmlspecialchars($row['fnm_ad']); ?>" required><br><br>
    <label>Date of Birth:</label>
    <input type="date" name="birthdate_ad" value="<?php echo htmlspecialchars($row['birthdate_ad']); ?>" required><br><br>
    <label>Email ID:</label>
    <input type="email" name="email_ad" value="<?php echo htmlspecialchars($row['email_ad']); ?>" required><br><br>
    <label>Password:</label>
    <input type="text" name="pass_ad" value="<?php echo htmlspecialchars($row['pass_ad']); ?>" required><br><br>
    <label>Phone Number:</label>
    <input type="text" name="phone_ad" value="<?php echo htmlspecialchars($row['phone_ad']); ?>" required><br><br>
    <label>Select Course:</label>
    <input type="text" name="course_ad" value="<?php echo htmlspecialchars($row['course_ad']); ?>" required><br><br>
    <label>Marit rank:</label>
    <input type="text" name="maritrank_ad" value="<?php echo htmlspecialchars($row['maritrank_ad']); ?>"><br><br>
    <label>Additional Message:</label>
    <textarea name="admsg_ad" rows="4" cols="30"><?php echo htmlspecialchars($row['admsg_ad']); ?></textarea><br><br>
    <button type="submit" name="update">Update</button>
</form>
</body>
</html>
