<?php
// delete_employee.php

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

    // Delete the employee record from the database
    $sql = "DELETE User, Employee
            FROM User
            INNER JOIN Employee ON User.user_id = Employee.user_id
            WHERE User.user_id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: display_employee.php");
        exit();
    } else {
        echo "Error deleting employee: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
