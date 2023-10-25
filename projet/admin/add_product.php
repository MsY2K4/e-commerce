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
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $_FILES['image']['name'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    // Perform database insertion here
    // Example code using MySQLi
    $conn = new mysqli('localhost', 'root', '', 'mydatabase');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO product (image_url, name, price, quantity, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $image, $name, $price, $quantity, $description);
    if ($stmt->execute()) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
    }

} else {
    // User is not an admin, log them out
    unset($_SESSION['user_id']);
    session_destroy();
    header('Location: ../login.html'); // Redirect to the login page or any other appropriate action
    exit;
}
?>

