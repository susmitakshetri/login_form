<?php
 session_start();
 include "config.php";
  $message = "" ;
  
  if (isset($_POST['registet'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($username == "" || $email == "" || $password == "") {
        $message = "All fields are required!";
    } else {
        $sql = "SELECT * FROM users WHERE username = '$username' OR email= '$email'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $message = "Username or Email already exists!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hash')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
  }
    ?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">
<h2>Create Account</h2>
<p class="msg"><?php echo $message; ?></p>


<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>


<a href="login.php">Already have an account? Login</a>
</div>
</body>
</html>