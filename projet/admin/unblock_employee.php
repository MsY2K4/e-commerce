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
$sql = "SELECT id,u_id,type FROM blocked_employee WHERE id = '$userID'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $Type = $row['type'];
    $employee_id = $row['id'];
    $user_id = $row['u_id'];

    // Insert the selected user data into the blocked_employee table
    $EmployeeSQL = "INSERT INTO employee (employee_id, user_id, employee_type) VALUES ('$employee_id', '$user_id', '$Type')";
    if ($conn->query($EmployeeSQL) === TRUE) {
        // User data inserted successfully, now delete the user from the employee table
        $deleteBlockedEmployeeSQL = "DELETE FROM blocked_employee WHERE id = '$userID'";
        if ($conn->query($deleteBlockedEmployeeSQL) === TRUE) {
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
