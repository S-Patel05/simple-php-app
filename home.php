<?php
session_start();

// If not logged in → redirect
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>

    <p>You are successfully logged in.</p>

    <a href="logout.php">Logout</a>
</body>
</html>
