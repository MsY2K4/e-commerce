<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to the login page or any other appropriate action
    header('Location: ../login.html');
    exit;
}

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the user's role from the Admin table
$user_id = $_SESSION['user_id'];
$admin_query = "SELECT * FROM Admin WHERE user_id = $user_id";
$admin_result = $conn->query($admin_query);

if ($admin_result && $admin_result->num_rows > 0) {
    // User is an admin

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve the employee ID from the query parameter
    $user_id = $_GET["id"];

    // Delete the employee record from the database
    $sql = "DELETE User, client
            FROM User
            INNER JOIN client ON User.user_id = client.user_id
            WHERE User.user_id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: display_client.php");
        exit();
    } else {
        echo "Error deleting employee: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
} else {
    // User is not an admin, log them out
    unset($_SESSION['user_id']);
    session_destroy();
    header('Location: ../login.html'); // Redirect to the login page or any other appropriate action
    exit;
}
?>
