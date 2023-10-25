<?php
session_start();
// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Retrieve the logged-in user's ID
$userID = $_SESSION['user_id'];

// Fetch all checkout records
$sql = "SELECT * FROM checkout where added_by='$userID'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Checkout Operations</h1>";
    echo "<table>";
    echo "<tr><th>Checkout ID</th><th>Full Name</th><th>Email</th><th>Address 1</th><th>Address 2</th><th>Date</th><th>Total Price</th><th>Status</th><th>Print</th></tr>";

    // Loop through each checkout record
    while ($checkout = $result->fetch_assoc()) {
        echo "<tr class='checkout-row'>";
        echo "<td>" . $checkout['id'] . "</td>";
        echo "<td>" . $checkout['full_name'] . "</td>";
        echo "<td>" . $checkout['email'] . "</td>";
        echo "<td>" . $checkout['address1'] . "</td>";
        echo "<td>" . $checkout['address2'] . "</td>";
        echo "<td>" . $checkout['date'] . "</td>";
        echo "<td>" . $checkout['total_price'] . "</td>";
        echo "<td>" . $checkout['status'] . "</td>";
        echo "<td><a href='generate_receipt.php?checkout_id=" . $checkout['id'] . "'>Print Receipt</a></td>";


        echo "</tr>";

        // Fetch checkout items for the current checkout ID
        $checkoutID = $checkout['id'];
        $itemsSql = "SELECT p.name, p.price, ci.quantity
                     FROM checkout_items ci
                     INNER JOIN product p ON ci.product_id = p.product_id
                     WHERE ci.checkout_id = $checkoutID";
        $itemsResult = $conn->query($itemsSql);

        if ($itemsResult->num_rows > 0) {
            echo "<tr class='checkout-items-row'>";
            echo "<td colspan='7' class='checkout-items'>";
            echo "<table>";
            echo "<tr><th>Product Name</th><th>Price</th><th>Quantity</th></tr>";

            // Loop through each checkout item
            while ($item = $itemsResult->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $item['name'] . "</td>";
                echo "<td>" . $item['price'] . "</td>";
                echo "<td>" . $item['quantity'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</td>";
            echo "</tr>";
        }
    }

    echo "</table>";
} else {
    echo "No checkout operations found.";
}

$conn->close();
?>

<script>
// Add event listener to each row of the checkout table
const checkoutRows = document.querySelectorAll('.checkout-row');
checkoutRows.forEach(row => {
    row.addEventListener('click', () => {
        // Toggle the visibility of checkout items within the clicked row
        const checkoutItemsRow = row.nextElementSibling;
        checkoutItemsRow.classList.toggle('show');
    });
});
</script>

<style>
.checkout-items-row {
    display: none;
}

.checkout-items-row.show {
    display: table-row;
}
</style>
