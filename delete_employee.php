<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM employees WHERE id='$id'");
}

header("Location: view_employees.php");
exit();
?>
