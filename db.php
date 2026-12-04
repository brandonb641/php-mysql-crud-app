
<?php
$host = "host.docker.internal";
$username = "root";
$password = "";
$database = "php_crud_db";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
