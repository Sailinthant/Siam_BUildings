<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "campus_map";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>

<!-- username: admin
password: admin123 -->

<!--test account -->
<!-- username: test
password: test1234 -->