<?php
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

// Retrieve the product ID from the query parameter
if(isset($_GET["id"])) {
    $product_id = $_GET["id"];
    
    // Delete the product record from the database
    $sql = "DELETE FROM product WHERE product_id = '$product_id'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: product_table.php");
        exit();
    } else {
        echo "Error deleting product: " . $conn->error;
    }
} else {
    echo "Invalid product ID.";
    exit();
}

// Close the database connection
$conn->close();
?>
