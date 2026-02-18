<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Manage Admission</title></head>
<link rel="stylesheet" href="/project webdev/css/admission_manage.css">
<body>
    <div class="manage-container">
        <h2>Admission Management</h2>
        <ul>
            <li><a href="/project webdev/admission.html">Add Admission</a></li>
            <li><a href="CRUD/admission/phpforadmission_read.php">View / Edit / Delete Admissions</a></li>
            <li><a href="CRUD/admission/admission_exportintxt.php">Export data into txt file</a></li>
        </ul>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
<!-- // filepath: c:\xampp\htdocs\project webdev\admin\admission_manage.php -->