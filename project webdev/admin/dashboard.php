<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/project webdev/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h2>
        <a href="logout.php">Logout</a>
        <hr>
        <ul>
            <li><a href="admission_manage.php">Manage Admissions</a></li>
            <li><a href="login_manage.php">Manage Logins</a></li>
        </ul>
    </div> 
</body>
</html>
<!-- // filepath: c:\xampp\htdocs\project webdev\admin\dashboard.php -->