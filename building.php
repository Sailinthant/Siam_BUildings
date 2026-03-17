<?php

include("config/database.php");

$id = $_GET['id'];

$sql = "SELECT * FROM buildings WHERE id=$id";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

?>

<h1><?php echo $row['name']; ?></h1>

<img src="images/<?php echo $row['image']; ?>" width="400">

<p><?php echo $row['description']; ?></p>