<?php
session_start();
include 'db_connect.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if($user && $password === $user['password']) {


 
        // Set session variables
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_login'] = time(); // for session timeout
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid username or password. <a href='login.php'>Try again</a>";
    }
}
?>
