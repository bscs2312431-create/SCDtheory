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
  die("Task ID is missing");
}

$id = intval($_GET['id']);



$sql = "SELECT * FROM tasks WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows !== 1) {
  die("Task not found");
}

$task = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Task</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; }
    form { display: flex; flex-direction: column; gap: 10px; }
    label { font-weight: bold; }
    input, textarea { padding: 8px; font-size: 1rem; }
    button { padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; }
    button:hover { background-color: #0056b3; }
    a { display: inline-block; margin-top: 15px; }
  </style>
</head>
<body>
  <h1>Edit Task</h1>
  <form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $task['id']; ?>" />

    <label for="title">Title:</label>
    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required />

    <label for="description">Description:</label>
    <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($task['description']); ?></textarea>

    <label for="due_date">Due Date:</label>
    <input type="date" id="due_date" name="due_date" value="<?php echo htmlspecialchars($task['due_date']); ?>" required />

    <button type="submit">Update Task</button>
  </form>

  <a href="listing.php">Back to Task List</a>
</body>
</html>

<?php
$conn->close();
?>