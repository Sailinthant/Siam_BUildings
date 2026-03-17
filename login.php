<?php
session_start();
include("config/database.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows == 1){

$_SESSION['user'] = $username;

header("Location: admin.php");

}else{

$error = "Invalid login";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Campus Map Login</title>
</head>

<body>

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

<a href="register.php">Create Account</a>

<?php if(isset($error)){ echo $error; } ?>

</body>
</html>