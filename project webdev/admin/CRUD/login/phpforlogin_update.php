<?php

include __DIR__ . "/../../../config/db.php";
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Fetch existing data
    $sql = "SELECT * FROM `login page` WHERE id_lg = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id_lg']);
    $usernameORemail = $_POST['usernameORemail_lg'];
    $password_lg = $_POST['password_lg'];

    $sql = "UPDATE `login page` SET usernameORemail_lg=?, password_lg=? WHERE id_lg=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $usernameORemail, $password_lg, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Record updated successfully!');window.location.href='phpforlogin_read.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
    exit;
}
?>

<h2>Update Login Info</h2>
<form method="POST">
    <input type="hidden" name="id_lg" value="<?php echo htmlspecialchars($row['id_lg']); ?>">
    <label>Username or Email:</label>
    <input type="text" name="usernameORemail_lg" value="<?php echo htmlspecialchars($row['usernameORemail_lg']); ?>" required><br><br>
    <label>Password:</label>
    <input type="text" name="password_lg" value="<?php echo htmlspecialchars($row['password_lg']); ?>" required><br><br>
    <button type="submit" name="update">Update</button>
</form>