<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<h2>Campus Map Admin</h2>

<a href="logout.php">Logout</a>

<br><br>

<a href="add_building.php">Add New Building</a>

<br><br>

<a href="map.php">View Map</a>