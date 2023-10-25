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



    // Insert the selected user data into the blocked_employee table
    $adminsql = "INSERT INTO admin ( user_id) VALUES ('$userID')";
    if ($conn->query($adminsql) === TRUE) {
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

// Close the database connection
$conn->close();
?>
