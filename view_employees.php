<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$search = "";
$sql = "SELECT * FROM employees ORDER BY id DESC";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM employees WHERE name LIKE '%$search%' ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employees</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="topbar">
            <h1>Employee List</h1>
            <nav class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="add_employee.php">Add Employee</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div class="card">
            <form method="GET" action="" class="search-bar">
                <input type="text" name="search" id="searchInput" placeholder="Search by employee name" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn small-btn">Search</button>
                <a href="view_employees.php" class="btn btn-light small-btn">Reset</a>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Position</th>
                            <th>Salary</th>
                            <th>Joining Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="employeeTable">
                        <?php if (mysqli_num_rows($result) > 0) { ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['position']); ?></td>
                                    <td><?php echo number_format($row['salary'], 2); ?></td>
                                    <td><?php echo $row['joining_date']; ?></td>
                                    <td>
                                        <a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn small-btn">Edit</a>
                                        <a href="delete_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-danger small-btn delete-link">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="no-data">No employees found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
