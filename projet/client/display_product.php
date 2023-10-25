<!DOCTYPE html>
<html>
<head>
    <title>Product Display</title>
    <link rel="stylesheet" type="text/css" href="display_product.css">
</head>
<body>
    <h1>Product Display</h1>

    <form action="display_product.php" method="GET">
        <label for="sort">Sort by:</label>
        <select name="sort" id="sort">
            <option value="">-- Select Sorting Option --</option>
            <option value="price">Price</option>
            <option value="quantity">Quantity</option>
        </select>
        <input type="submit" value="Sort">
    </form>

<?php
// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if a sorting option is selected
$sort = $_GET['sort'] ?? '';

// Construct the SQL query based on the selected sorting option
if ($sort === 'price') {
    $sql = "SELECT * FROM product ORDER BY price";
} elseif ($sort === 'quantity') {
    $sql = "SELECT * FROM product ORDER BY quantity";
} else {
    $sql = "SELECT * FROM product";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='product-container'>";
    while ($row = $result->fetch_assoc()) {
        $image = $row['image_url'];
        $name = $row['name'];
        $price = $row['price'];
        $quantity = $row['quantity'];
        $description = $row['description'];

        // Display product information
        echo "<div class='product'>";
        echo "<img src='$image' alt='$name' width='100'><br>";
        echo "Name: $name<br>";
        echo "Price: $price<br>";
        echo "Quantity: $quantity<br>";
        echo "Description: $description<br>";
        echo "<form action='add_to_cart.php' method='POST'>";
        echo "<input type='hidden' name='product_id' value='".$row['product_id']."'>";
        echo "Quantity: <input type='number' name='quantity_input' value='1' min='1' max='$quantity'><br>";
        echo "<input type='submit' value='Add to Cart'>";
        echo "</form>";
        echo "</div>";
    }
    echo "</div>";
} else {
    echo "No products found.";
}

$conn->close();
?>

</body>
</html>
