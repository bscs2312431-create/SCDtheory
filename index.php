<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Task Manager - Add Task</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; }
    form { display: flex; flex-direction: column; gap: 10px; }
    label { font-weight: bold; }
    input, textarea { padding: 8px; font-size: 1rem; }
    button { padding: 10px; background-color: #28a745; color: white; border: none; cursor: pointer; }
    button:hover { background-color: #218838; }
    a { display: inline-block; margin-top: 15px; }
  </style>
</head>
<body>
  <h1>Add New Task</h1>
  <form action="process.php" method="post">
    <label for="title">Title:</label>
    <input type="text" id="title" name="title" required />

    <label for="description">Description:</label>
    <textarea id="description" name="description" rows="4" required></textarea>

    <label for="due_date">Due Date:</label>
    <input type="date" id="due_date" name="due_date" required />

    <button type="submit">Add Task</button>
  </form>
  <a href="listing.php">View Task List</a>
</body>
</html>