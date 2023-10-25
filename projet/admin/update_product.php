<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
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
if (isset($_GET["id"])) {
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
    } else {
        echo "Product not found.";
        exit();
    }
} else {
    echo "Invalid product ID.";
    exit();
}

// Process the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = $_POST["name"];
    $new_price = $_POST["price"];
    $new_stock = $_POST["stock"];
    $new_description = $_POST["description"];

    // Check if a new image is uploaded
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] === UPLOAD_ERR_OK) {
        $new_image = $_FILES['new_image']['name'];
        $temp_image = $_FILES['new_image']['tmp_name'];

        // Move the uploaded image to the desired location
        $upload_dir = "product_images/";
        $new_image_path = $upload_dir . $new_image;

        // Update the image URL in the database
        $sql = "UPDATE product SET image_url = '$new_image_path' WHERE product_id = '$product_id'";
        $conn->query($sql);
    }

    // Update the product record in the database
    $sql = "UPDATE product SET name = '$new_name', price = '$new_price', quantity = '$new_stock', description = '$new_description' WHERE product_id = '$product_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: product_table.php");
        exit();
    } else {
        echo "Error updating product: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

<h2>Update Product</h2>

<form action="update_product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" value="<?php echo $name; ?>"><br><br>

    <label for="price">Price:</label>
    <input type="number" name="price" id="price" step="0.01" value="<?php echo $price; ?>"><br><br>

    <label for="stock">Stock:</label>
    <input type="number" name="stock" id="stock" value="<?php echo $stock; ?>"><br><br>

    <label for="description">Description:</label><br>
    <textarea name="description" id="description" rows="5"><?php echo $description; ?></textarea><br><br>

    <label for="new_image">New Image:</label>
    <input type="file" name="new_image" id="new_image" accept="image/*"><br><br>

    <h4>Current Image:</h4>
    <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" width="200"><br><br>

    <input type="submit" value="Update Product">
</form>

</body>
</html>
