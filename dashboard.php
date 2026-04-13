<?php
session_start();

// Protect page
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Employee System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="topbar">
            <h1>Employee Management System</h1>
            <div class="topbar-right">
                <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                <a href="logout.php" class="btn btn-danger small-btn">Logout</a>
            </div>
        </header>

        <div class="card">
            <h2>Dashboard</h2>
            <p class="subtitle">Manage employees with simple options below.</p>

            <div class="dashboard-links">
                <a href="add_employee.php" class="dashboard-box">Add Employee</a>
                <a href="view_employees.php" class="dashboard-box">View Employees</a>
                <a href="logout.php" class="dashboard-box danger-box">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
