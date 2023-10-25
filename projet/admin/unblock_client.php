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

// Fetch the  selected user from the database
$sql = "SELECT u_id ,id FROM blocked_client WHERE id = '$userID'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $client_id = $row['id'];
    $user_id=$row['u_id'];

    // Insert the selected user data into the blocked_employee table
    $clientSQL = "INSERT INTO client (client_id, user_id) VALUES ('$client_id', '$user_id')";
    if ($conn->query($clientSQL) === TRUE) {
        // User data inserted successfully, now delete the user from the employee table
        $deleteBlockedClientSQL = "DELETE FROM blocked_client WHERE u_id = '$user_id'";
        if ($conn->query($deleteBlockedClientSQL) === TRUE) {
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
