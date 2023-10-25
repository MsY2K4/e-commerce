<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $index = $_POST['index'];

    // Check if the cart exists in the session
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        // Remove the product from the cart based on the index
        unset($_SESSION['cart'][$index]);

        // Reorder the cart array to maintain consecutive numeric keys
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// Redirect back to the display cart page
header("Location: display_cart.php");
exit();
?>
