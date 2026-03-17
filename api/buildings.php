<?php
include("../config/database.php");

$sql = "SELECT * FROM buildings";
$result = $conn->query($sql);

$buildings = [];

while($row = $result->fetch_assoc()) {
    $buildings[] = $row;
}

echo json_encode($buildings);
?>