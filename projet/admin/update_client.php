<?php
// update_client.php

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

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve the client ID from the query parameter
    $client_id = $_GET["id"];

    // Fetch the client record from the database
    $sql = "SELECT User.user_id, User.username, User.password FROM User
            INNER JOIN client ON User.user_id = client.user_id
            WHERE client.user_id = '$client_id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $username = $row["username"];
        $password = $row["password"];
    } else {
        echo "Client not found.";
        exit();
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the form data
    $client_id = $_POST["client_id"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Update the client record in the database
    $sql = "UPDATE User
            INNER JOIN client ON User.user_id = client.user_id
            SET User.username = '$username', User.password = '$password'
            WHERE client.user_id = '$client_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: display_client.php");
        exit();
    } else {
        echo "Error updating client: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Client</title>
</head>
<body>
    <h2>Update Client</h2>

    <form action="update_client.php" method="POST">
        <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">

        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?php echo $username; ?>"><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" value="<?php echo $password; ?>"><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
