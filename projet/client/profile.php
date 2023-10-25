<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page or any other appropriate action
    header('Location: ../login.html');
    exit;
}

$user_id = $_SESSION['user_id'];

$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "mydatabase";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM User WHERE user_id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $user_id = $row["user_id"];
    $username = $row["username"];
    $password = $row["password"];

    echo "User ID: $user_id<br>";
    echo "Username: $username<br>";
    echo "Password: $password<br>";
} else {
    echo "User not found.";
}

$conn->close();
?>
