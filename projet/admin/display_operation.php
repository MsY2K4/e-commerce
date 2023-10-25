<?php
// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if a status update request is submitted
if (isset($_POST['status']) && isset($_POST['checkout_id'])) {
    $status = $_POST['status'];
    $checkoutID = $_POST['checkout_id'];

    // Update the status of the selected row
    $updateSql = "UPDATE checkout SET status = '$status' WHERE id = $checkoutID";
    if ($conn->query($updateSql) === TRUE) {
        echo "Status updated successfully.";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}

// Fetch all checkout records
$sql = "SELECT * FROM checkout WHERE status='on progress'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Checkout Operations</h1>";
    echo "<table>";
    echo "<tr><th>Checkout ID</th><th>Full Name</th><th>Email</th><th>Address 1</th><th>Date</th><th>Total Price</th><th>Status</th><th>Actions</th></tr>";

    // Loop through each checkout record
    while ($checkout = $result->fetch_assoc()) {
        echo "<tr class='checkout-row'>";
        echo "<td>" . $checkout['id'] . "</td>";
        echo "<td>" . $checkout['full_name'] . "</td>";
        echo "<td>" . $checkout['email'] . "</td>";
        echo "<td>" . $checkout['address1'] . "</td>";
        echo "<td>" . $checkout['date'] . "</td>";
        echo "<td>" . $checkout['total_price'] . "</td>";
        echo "<td>" . $checkout['status'] . "</td>";
        echo "<td>";
        echo "<form method='POST' action=''>";
        echo "<input type='hidden' name='checkout_id' value='" . $checkout['id'] . "'>";
        echo "<select name='status'>";
        echo "<option value='On Progress'>On Progress</option>";
        echo "<option value='Completed'>Completed</option>";
        echo "<option value='Cancelled'>Cancelled</option>";
        echo "</select>";
        echo "<input type='submit' value='Update'>";
        echo "</form>";
        echo "</td>";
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
            echo "<td colspan='8' class='checkout-items'>";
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
