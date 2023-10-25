<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to the login page or any other appropriate action
    header('Location: ../login.html');
    exit;
}

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'mydatabase');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the user's role from the Admin table
$user_id = $_SESSION['user_id'];
$admin_query = "SELECT * FROM Admin WHERE user_id = $user_id";
$admin_result = $conn->query($admin_query);

if ($admin_result && $admin_result->num_rows > 0) {
    // User is an admin, proceed with employee creation
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve the form data
        $username = $_POST["username"];
        $password = $_POST["password"];
        $employee_type = $_POST["employee_type"];

        // Validate and process the form data
        // (Add your validation and processing logic here)

        // Assuming you have a database connection, you can insert the employee record into the database
        // Make sure to adjust the database connection details accordingly
        $servername = "localhost";
        $username_db = "root";
        $password_db = "";
        $dbname = "mydatabase";

        // Create the database connection
        $conn = new mysqli($servername, $username_db, $password_db, $dbname);

        // Check the connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Insert the employee record into the Employee table
        $sql_user = "INSERT INTO User (username, password) VALUES ('$username', '$password')";
        if ($conn->query($sql_user) === TRUE) {
            // Get the user_id of the newly created user
            $user_id = $conn->insert_id;

            // Insert the employee record into the Employee table
            $sql_employee = "INSERT INTO Employee (user_id, employee_type) VALUES ('$user_id', '$employee_type')";
            if ($conn->query($sql_employee) === TRUE) {
                echo "Employee created successfully.";
            } else {
                echo "Error: " . $sql_employee . "<br>" . $conn->error;
            }
        } else {
            echo "Error: " . $sql_user . "<br>" . $conn->error;
        }

        // Close the database connection
        $conn->close();
    }
} else {
    // User is not an admin, log them out
    unset($_SESSION['user_id']);
    session_destroy();
    header('Location: ../login.html'); // Redirect to the login page or any other appropriate action
    exit;
}
?>
