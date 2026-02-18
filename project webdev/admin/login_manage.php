<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Manage Logins</title></head>
<body>
    <h2>Login Management</h2>
    <ul>
        <li><a href="/project webdev/loginpage.html">Add User</a></li>
        <li><a href="crud/login/phpforlogin_read.php">View / Edit / Delete Users</a></li>
        <li><a href="crud/login/login_exportintxt.php">get data into txt file</a></li>
    </ul>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
