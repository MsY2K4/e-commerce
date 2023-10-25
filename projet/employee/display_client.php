<?php
// display_clients.php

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

// Fetch the client records
$sql = "SELECT User.user_id, User.username, User.password FROM User
        INNER JOIN Client ON User.user_id = Client.user_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client List</title>
</head>
<body>
    <h2>Client List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Password</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["user_id"]; ?></td>
                <td><?php echo $row["username"]; ?></td>
                <td><?php echo $row["password"]; ?></td>
                <td>
                    <a href="update_client.php?id=<?php echo $row['user_id']; ?>">Update</a>
                    <a class="btn_d" href="delete_client.php?id=<?php echo $row['user_id']; ?>">Delete</a>
                    <a class="btn_d" href="block_client.php?id=<?php echo $row['user_id']; ?>">Block</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
