<?php
include("config/database.php");

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if($result->num_rows > 0){

$message = "Username already exists.";

}else{

$sql = "INSERT INTO users (username,password)
VALUES ('$username','$password')";

if($conn->query($sql) === TRUE){

$message = "Registration successful. <a href='login.php'>Login here</a>";

}else{

$message = "Error creating account.";

}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>

<body>

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Register</button>

</form>

<p><?php echo $message; ?></p>

<a href="login.php">Back to Login</a>

</body>
</html>