<?php
session_start();

// Check if the cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty. Please add products before checking out.";
    exit;
}

// Retrieve the form data
$fullName = $_POST['full_name'];
$email = $_POST['email'];
$address1 = $_POST['address1'];
$address2 = $_POST['address2'];

// Calculate the total price and gather product information
$totalPrice = 0;
$checkoutItems = array();
foreach ($_SESSION['cart'] as $product) {
    $totalPrice += $product['price'] * $product['quantity'];

    $checkoutItems[] = array(
        'product_id' => $product['product_id'],
        'quantity' => $product['quantity']
    );
}

// Retrieve the logged-in user's ID
$userID = $_SESSION['user_id'];

// Perform database insertion here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert into the checkout table
$stmtCheckout = $conn->prepare("INSERT INTO checkout (full_name, email, address1, address2, operation_id, total_price, added_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
$operationId = uniqid(); // Generate a unique operation ID
$stmtCheckout->bind_param("ssssssd", $fullName, $email, $address1, $address2, $operationId, $totalPrice, $userID);
if ($stmtCheckout->execute()) {
    $checkoutId = $stmtCheckout->insert_id;

    // Insert into the checkout_items table
    $stmtItems = $conn->prepare("INSERT INTO checkout_items (checkout_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmtItems->bind_param("iii", $checkoutId, $productId, $quantity);
    foreach ($checkoutItems as $item) {
        $productId = $item['product_id'];
        $quantity = $item['quantity'];
        $stmtItems->execute();
    }

    // Clear the cart after successful checkout
    unset($_SESSION['cart']);

    echo "Checkout successful. Your checkout ID is: " . $checkoutId;
} else {
    echo "Error occurred during checkout.";
}

$stmtCheckout->close();
$stmtItems->close();
$conn->close();
?>
