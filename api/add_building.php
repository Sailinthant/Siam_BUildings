<?php

include("../config/database.php");

$name = $_POST['name'];
$short = $_POST['short_name'];
$desc = $_POST['description'];
$lat = $_POST['latitude'];
$lng = $_POST['longitude'];

$sql = "INSERT INTO buildings
(name, short_name, description, latitude, longitude)
VALUES
('$name','$short','$desc','$lat','$lng')";

$conn->query($sql);

header("Location: ../map.php");