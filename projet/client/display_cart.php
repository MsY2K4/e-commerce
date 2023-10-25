<?php
session_start();

// Check if the cart exists in the session
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    // Display cart items
    foreach ($_SESSION['cart'] as $index => $product) {
        $image = $product['image_url'];
        $name = $product['name'];
        $quantity = $product['quantity'];
        $price = $product['price']*$quantity;
        
        $description = $product['description'];

        // Display product information
        echo "<div class='cart-item'>";
        echo "<img src='$image' alt='$name' width='100'><br>";
        echo "Name: $name<br>";
        echo "Price: $price<br>";
        echo "Quantity: $quantity<br>";
        echo "Description: $description<br>";

        // Add a remove button for each cart item
        echo "<form action='remove_from_cart.php' method='post'>";
        echo "<input type='hidden' name='index' value='$index'>";
        echo "<input type='submit' value='Remove from Cart'>";
        echo "</form>";

        echo "</div>";
    }
} else {
    // Display message if cart is empty
    echo "Your cart is empty.";
}
?>
