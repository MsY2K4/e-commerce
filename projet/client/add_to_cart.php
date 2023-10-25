<?php
session_start();

// Check if the product ID and quantity are provided
if (!isset($_POST['product_id']) || !isset($_POST['quantity_input'])) {
    echo "Invalid request.";
    exit;
}

// Retrieve the product ID and quantity from the form submission
$productID = $_POST['product_id'];
$quantity = $_POST['quantity_input'];

// Check if the product ID and quantity are valid
if (!is_numeric($productID) || !is_numeric($quantity) || $quantity <= 0) {
    echo "Invalid product ID or quantity.";
    exit;
}

// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the SQL statement to fetch the product details
$stmt = $conn->prepare("SELECT * FROM product WHERE product_id = ?");
$stmt->bind_param("i", $productID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch the product details
    $product = $result->fetch_assoc();

    // Calculate the total price based on the quantity chosen
    $totalPrice = $product['price'] * $quantity;

    // Add the product to the cart with the chosen quantity and total price
    $product['quantity'] = $quantity;
    $product['total_price'] = $totalPrice;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    $_SESSION['cart'][] = $product;

    echo "Product added to the cart successfully.";
} else {
    echo "Product not found.";
}

$conn->close();
?>
