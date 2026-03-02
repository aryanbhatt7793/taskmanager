<?php
include 'config.php';

$title = $_POST['title'];
$subject = $_POST['subject'];

$sql = "INSERT INTO tasks (title, subject) VALUES ('$title', '$subject')";
mysqli_query($conn, $sql);

header("Location: index.php");
?>