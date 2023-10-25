<?php
// block_employee.php

// Assuming you have a database connection, adjust the database connection details accordingly
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase";

// Get the user_id from the query parameter
$userID = $_GET['id'];

// Create the database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the employee_type of the selected user from the database
$sql = "SELECT employee_type,employee_id FROM Employee WHERE user_id = '$userID'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $employeeType = $row['employee_type'];
    $employee_id = $row['employee_id'];

    // Insert the selected user data into the blocked_employee table
    $blockedEmployeeSQL = "INSERT INTO blocked_employee (id, u_id, type) VALUES ('$employee_id', '$userID', '$employeeType')";
    if ($conn->query($blockedEmployeeSQL) === TRUE) {
        // User data inserted successfully, now delete the user from the employee table
        $deleteEmployeeSQL = "DELETE FROM Employee WHERE user_id = '$userID'";
        if ($conn->query($deleteEmployeeSQL) === TRUE) {
            echo "User blocked and deleted successfully.";
        } else {
            echo "Error deleting user: " . $conn->error;
        }
    } else {
        echo "Error blocking user: " . $conn->error;
    }
} else {
    echo "Invalid user.";
}

// Close the database connection
$conn->close();
?>
