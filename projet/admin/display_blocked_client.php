<?php
// display_blocked_employee.php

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

// Fetch the blocked employees and their related information
$sql = "SELECT blocked_client.id, User.username, User.password FROM blocked_client
        INNER JOIN User ON blocked_client.u_id = User.user_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blocked Client</title>
</head>
<body>
    <h2>Blocked Client</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["username"]; ?></td>
                <td><?php echo $row["password"]; ?></td>
                <td>
                    <a class="btn_d" href="unblock_client.php?id=<?php echo $row['id']; ?>">Unblock</a>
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
