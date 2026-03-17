<?php
session_start();
include("config/data base.php");

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$description = $_POST['description'];
$lat = $_POST['latitude'];
$lng = $_POST['longitude'];
$icon = $_POST['icon'];

$sql = "INSERT INTO buildings(name,description,latitude,longitude,icon)
VALUES('$name','$description','$lat','$lng','$icon')";

$conn->query($sql);

echo "Building added successfully";

}
?>

<h2>Add Building</h2>

<form method="POST">

<input name="name" placeholder="Building Name" required>

<input name="description" placeholder="Description" required>

<input name="latitude" placeholder="Latitude" required>

<input name="longitude" placeholder="Longitude" required>

<input name="icon" placeholder="Icon filename (example: library.png)">

<button type="submit">Add Building</button>

</form>