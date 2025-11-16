<?php
session_start();
include "config.php";

$message = "";

if(isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

if($username == "" || $password == "") {
    $message = "Both field are required!";
} else {
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) == 1){
    $rows = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {
      $_SESSION['user'] = $row['username'];
      header("Location: home.php");
      exit();
    } else {
      $message = "Incorrect password!";
    }
  } else {
    $message = "username not found";
   }
  }

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">
<h2>Login</h2>
<p class="msg"><?php echo $message; ?></p>


<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>


<a href="register.php">Create an account</a>
</div>
</body>
</html>