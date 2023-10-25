<!DOCTYPE html>
<html>
<head>
    <title>Product Display</title>
    <link rel="stylesheet" type="text/css" href="display_product.css">
</head>
<body>
<?php
// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM product";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Name</th>";
    echo "<th>Quantity</th>";
    echo "<th>Price</th>";
    echo "<th>Actions</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        $id = $row['product_id'];
        $name = $row['name'];
        $quantity = $row['quantity'];
        $price = $row['price'];
        
        echo "<tr>";
        echo "<td>$id</td>";
        echo "<td>$name</td>";
        echo "<td>$quantity</td>";
        echo "<td>$price</td>";
        echo "<td>";
        echo "<a href='view_product.php?id=$id'>View</a> ";
        echo "<a href='update_product.php?id=$id'>Update</a> ";
        echo "<a href='delete_product.php?id=$id'>Delete</a>";
        echo "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "No products found.";
}

$conn->close();
?>

</body>
</html>
