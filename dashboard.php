<?php
session_start();

// Session timeout in seconds (e.g., 300 seconds = 5 min)
$timeout_duration = 300;

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check session timeout
if (isset($_SESSION['last_login']) && (time() - $_SESSION['last_login']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit();
}

// Update last login time
$_SESSION['last_login'] = time();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>Your role: <?php echo $_SESSION['role']; ?></p>
<p><a href="logout.php">Logout</a></p>
</body>
</html>
