<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Only process if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if all required fields are set
    if (isset($_POST['title'], $_POST['description'], $_POST['due_date'])) {
        // Sanitize inputs
        $title = $conn->real_escape_string(trim($_POST['title']));
        $description = $conn->real_escape_string(trim($_POST['description']));
        $due_date = trim($_POST['due_date']);

        // Validate date format YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
            die("Invalid date format.");
        }

        // Prepare and execute query safely using prepared statements
        $stmt = $conn->prepare("INSERT INTO tasks (title, description, due_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $due_date);

        if ($stmt->execute()) {
            // Redirect after successful insert
            header("Location: listing.php?msg=Task added successfully");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        die("Please fill in all fields.");
    }
} else {
    die("Invalid request.");
}

$conn->close();
?>