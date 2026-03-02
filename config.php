<?php

$host = "taskmanager25mcc200028.mysql.database.azure.com";
$user = "taskadmin@taskmanager25mcc200028";
$password = "YOUR_PASSWORD";
$database = "taskmanager";

$conn = mysqli_init();

mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

mysqli_real_connect(
    $conn,
    $host,
    $user,
    $password,
    $database,
    3306,
    NULL,
    MYSQLI_CLIENT_SSL
);

if (mysqli_connect_errno()) {
    die("Connection failed: " . mysqli_connect_error());
}

?>