<?php
// display_employees.php

// Assuming you have a database connection, adjust the database connection details accordingly
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase";

// Create the database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the employee records
$sql = "SELECT User.user_id, User.username, User.password, Employee.employee_type,Employee.employee_id FROM User
        INNER JOIN Employee ON User.user_id = Employee.user_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
</head>
<body>
    <h2>Employee List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Password</th>
            <th>Type</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["employee_id"]; ?></td>
                <td><?php echo $row["username"]; ?></td>
                <td><?php echo $row["password"]; ?></td>
                <td><?php echo $row["employee_type"]; ?></td>
                <td>
                    <a href="update_employee.php?id=<?php echo $row['user_id']; ?>">Update</a>
                    <a class="btn_d" href="delete_employee.php?id=<?php echo $row['user_id']; ?>">Delete</a>
                    <a class="btn_d" href="block_employee.php?id=<?php echo $row['user_id']; ?>">Block</a>
                    <a class="btn_d" href="make_admin.php?id=<?php echo $row['user_id']; ?>">Make Admin</a>

                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
