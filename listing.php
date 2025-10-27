<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM tasks ORDER BY due_date ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Task List</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background-color: #f8f9fa; }
    a.button { padding: 5px 10px; text-decoration: none; color: white; border-radius: 4px; }
    a.edit { background-color: #007bff; }
    a.delete { background-color: #dc3545; }
    .msg { margin: 15px 0; padding: 10px; background-color: #d4edda; color: #155724; border-radius: 4px; }
  </style>
</head>
<body>
  <h1>Task List</h1>

  <?php if (isset($_GET['msg'])): ?>
    <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>

  <a href="index.php">Add New Task</a>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Due Date</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
            <td><?php echo htmlspecialchars($row['due_date']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
              <a class="button edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
              <a class="button delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this task?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No tasks found. <a href="index.php">Add a task</a></p>
  <?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>