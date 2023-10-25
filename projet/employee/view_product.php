<!DOCTYPE html>
<html>
<head>
    <title>View Product</title>
    <link rel="stylesheet" type="text/css" href="view_product.css">
</head>
<body>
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
    
    // Fetch the product record from the database
    $sql = "SELECT * FROM product WHERE product_id = '$product_id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $image = $row["image_url"];
        $name = $row["name"];
        $price = $row["price"];
        $stock = $row["quantity"];
        $description = $row["description"];

        // Display the product information
        echo "<div class='product-container'>";
        echo "<img src='$image' alt='$name' width='200'><br>";
        echo "Name: $name<br>";
        echo "Price: $price<br>";
        echo "Stock: $stock<br>";
        echo "Description: $description<br>";
        echo "</div>";
    } else {
        echo "Product not found.";
    }
} else {
    echo "Invalid product ID.";
}

// Close the database connection
$conn->close();
?>
</body>
</html>
