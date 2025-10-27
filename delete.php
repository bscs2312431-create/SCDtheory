<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
  die("Task ID missing.");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM tasks WHERE id=$id";

if ($conn->query($sql) === TRUE) {
  header("Location: listing.php?msg=Task deleted successfully");
  exit;
} else {
  echo "Error deleting task: " . $conn->error;
}

$conn->close();
?>