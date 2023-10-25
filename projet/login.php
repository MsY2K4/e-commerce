<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $servername = "localhost";
  $username_db = "root";
  $password_db = "";
  $dbname = "mydatabase";

  $conn = new mysqli($servername, $username_db, $password_db, $dbname);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $sql = "SELECT * FROM User WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $user_id = $row["user_id"];

    $_SESSION['user_id'] = $user_id;

    $role = getRole($conn, $user_id);

    if ($role === "admin") {
      header("Location: admin/home.php");
      exit;
    } elseif ($role === "employee") {
      header("Location: employee/home.php");
      exit;
    } elseif ($role === "client") {
      header("Location: client/home.php");
      exit;
    }
  } else {
    echo "Invalid username or password.";
  }

  $conn->close();
}

function getRole($conn, $user_id) {
  $sql = "SELECT * FROM Admin WHERE user_id='$user_id'";
  $result = $conn->query($sql);
  if ($result->num_rows == 1) {
    return "admin";
  }

  $sql = "SELECT * FROM Employee WHERE user_id='$user_id'";
  $result = $conn->query($sql);
  if ($result->num_rows == 1) {
    return "employee";
  }

  $sql = "SELECT * FROM Client WHERE user_id='$user_id'";
  $result = $conn->query($sql);
  if ($result->num_rows == 1) {
    return "client";
  }

  return "";
}
?>
