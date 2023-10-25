<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" type="text/css" href="checkout.css">
</head>
<body>
    <h1>Checkout</h1>
    <form id="checkoutForm" method="post" action="process_checkout.php">
        <label for="full_name">Full Name:</label>
        <input type="text" name="full_name" id="full_name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>
        <label for="address1">Address 1:</label>
        <input type="text" name="address1" id="address1" required><br><br>
        <label for="address2">Address 2:</label>
        <input type="text" name="address2" id="address2"><br><br>
        <input type="submit" value="Checkout">
    </form>
</body>
</html>
