<?php
session_start();

// Perform database retrieval here
// Example code using MySQLi
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the checkout ID from the URL parameter
$checkoutId = $_GET['checkout_id'];

// Fetch checkout record
$sql = "SELECT * FROM checkout WHERE id = $checkoutId";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $checkout = $result->fetch_assoc();

    // Fetch checkout items for the current checkout ID
    $itemsSql = "SELECT p.name, p.price, ci.quantity
                 FROM checkout_items ci
                 INNER JOIN product p ON ci.product_id = p.product_id
                 WHERE ci.checkout_id = $checkoutId";
    $itemsResult = $conn->query($itemsSql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <style>
        /* Receipt Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .receipt {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .receipt-header img {
            height: 50px;
        }

        .receipt-header h1 {
            font-size: 24px;
            margin: 0;
        }

        .receipt-info {
            margin-bottom: 20px;
        }

        .receipt-info p {
            margin: 5px 0;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .receipt-table th,
        .receipt-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .receipt-table th {
            background-color: #f5f5f5;
            text-align: left;
        }

        .receipt-total {
            display: flex;
            justify-content: flex-end;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <img src="OCP_Group.svg.png" alt="Company Logo">
            <h2><?php echo $checkout['status']; ?></h2>
        </div>

        <div class="receipt-info">
            <p>Checkout ID: <?php echo $checkout['id']; ?></p>
            <p>Full Name: <?php echo $checkout['full_name']; ?></p>
            <p>Email: <?php echo $checkout['email']; ?></p>
            <p>Address 1: <?php echo $checkout['address1']; ?></p>
            <p>Address 2: <?php echo $checkout['address2']; ?></p>
            <p>Date: <?php echo $checkout['date']; ?></p>
        </div>

        <table class="receipt-table">
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php
            $totalPrice = 0;
            while ($item = $itemsResult->fetch_assoc()) {
                $subtotal = $item['price'] * $item['quantity'];
                $totalPrice += $subtotal;
            ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['price']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo $subtotal; ?></td>
            </tr>
            <?php } ?>
            <tr>
                <th colspan="3">Total Price</th>
                <td><?php echo $totalPrice; ?></td>
            </tr>
        </table>

        <p class="receipt-total">Total: <?php echo $totalPrice; ?></p>
    </div>
</body>
</html>

<?php
} else {
    echo "Checkout record not found.";
}

$conn->close();
?>
