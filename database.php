
<?php

$host = "sql108.byethost5.com";
$username = "b5_43626885";
$password = "PASSWORDISHIDDEN"; 
$database = "b5_43626885_CodeHive";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
