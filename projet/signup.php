<?php
// signup.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Retrieve the form data
  $username = $_POST["username"];
  $password = $_POST["password"];

  // Validate and process the form data
  // (Add your validation and processing logic here)

  // Assuming you have a database connection, you can insert the client account into the database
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

  // Insert the client account into the User table
  $sql_user = "INSERT INTO User (username, password) VALUES ('$username', '$password')";
  if ($conn->query($sql_user) === TRUE) {
    // Get the user_id of the newly created user
    $user_id = $conn->insert_id;

    // Insert the client account into the Client table
    $sql_client = "INSERT INTO Client (user_id) VALUES ('$user_id')";
    if ($conn->query($sql_client) === TRUE) {
        header("Location: login.html");
    } else {
      echo "Error: " . $sql_client . "<br>" . $conn->error;
    }
  } else {
    echo "Error: " . $sql_user . "<br>" . $conn->error;
  }

  // Close the database connection
  $conn->close();
}
?>
