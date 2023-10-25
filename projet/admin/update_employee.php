<?php
// update_employee.php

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

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve the employee ID from the query parameter
    $user_id = $_GET["id"];

    // Fetch the employee record from the database
    $sql = "SELECT User.user_id, User.username, User.password, Employee.employee_type
            FROM User
            INNER JOIN Employee ON User.user_id = Employee.user_id
            WHERE User.user_id = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $username = $row["username"];
        $password = $row["password"];
        $employee_type = $row["employee_type"];
    } else {
        echo "Employee not found.";
        exit();
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the form data
    $user_id = $_POST["user_id"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $employee_type = $_POST["employee_type"];

    // Update the employee record in the database
    $sql = "UPDATE User
            INNER JOIN Employee ON User.user_id = Employee.user_id
            SET User.username = '$username', User.password = '$password', Employee.employee_type = '$employee_type'
            WHERE User.user_id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: display_employee.php");
        exit();
            } else {
        echo "Error updating employee: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
</head>
<body>
    <h2>Update Employee</h2>

    <form action="update_employee.php" method="POST">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?php echo $username; ?>"><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" value="<?php echo $password; ?>"><br><br>

        <label for="employee_type">Employee Type:</label>
        <select name="employee_type" id="employee_type">
        <option value="">Select Employee Type</option>
            <option value="Manager">Manager</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Staff">Staff</option>
        </select><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
