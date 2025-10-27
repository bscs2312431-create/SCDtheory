<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    if (isset($_POST['id'], $_POST['title'], $_POST['description'], $_POST['due_date'])) {
        $id = intval($_POST['id']);
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $due_date = trim($_POST['due_date']);

        // Validate date format YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
            die("Invalid date format.");
        }

        // Use prepared statement for safety
        $stmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $description, $due_date, $id);

        if ($stmt->execute()) {
            header("Location: listing.php?msg=Task updated successfully");
            exit;
        } else {
            echo "Error updating task: " . $stmt->error;
        }
        $stmt->close();
    } else {
        die("Please fill in all required fields.");
    }
} else {
    die("Invalid request.");
}

$conn->close();
?>