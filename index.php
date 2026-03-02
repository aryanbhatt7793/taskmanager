<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>College Task Manager</title>
</head>
<body>

<h2>College Task Manager</h2>

<form method="POST" action="add.php">
    <input type="text" name="title" placeholder="Task" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <button type="submit">Add</button>
</form>

<hr>

<?php
$result = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)) {
    echo "<p>"
        . $row['title'] . " - " . $row['subject'] . " 
        <a href='delete.php?id=" . $row['id'] . "' 
        onclick=\"return confirm('Are you sure you want to delete this task?');\">
        Delete</a>
        </p>";
}
?>

</body>
</html>