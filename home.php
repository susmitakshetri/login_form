<?php
session_start();
if (!isset($_SESSION['user'])) {
header("Location: login.php");
exit();
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Home</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">
<h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>


<a href="logout.php" class="logout-btn">Logout</a>
</div>
</body>
</html>