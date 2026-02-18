<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
<!-- // filepath: c:\xampp\htdocs\project webdev\admin\logout.php -->