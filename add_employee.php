<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $position = trim($_POST['position']);
    $salary = trim($_POST['salary']);
    $joining_date = trim($_POST['joining_date']);

    if (!empty($name) && !empty($email) && !empty($phone) && !empty($position) && !empty($salary) && !empty($joining_date)) {
        $sql = "INSERT INTO employees (name, email, phone, position, salary, joining_date) 
                VALUES ('$name', '$email', '$phone', '$position', '$salary', '$joining_date')";

        if (mysqli_query($conn, $sql)) {
            $message = "Employee added successfully.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="topbar">
            <h1>Add Employee</h1>
            <nav class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="view_employees.php">View Employees</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div class="card form-card">
            <?php if (!empty($message)) { ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php } ?>

            <?php if (!empty($error)) { ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="position" required>
                </div>

                <div class="form-group">
                    <label>Salary</label>
                    <input type="number" step="0.01" name="salary" required>
                </div>

                <div class="form-group">
                    <label>Joining Date</label>
                    <input type="date" name="joining_date" required>
                </div>

                <button type="submit" class="btn">Save Employee</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
