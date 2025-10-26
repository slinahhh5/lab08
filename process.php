<?php
session_start();

$username = $_POST['na5thapr'] ?? '';
$password = $_POST['sws01187'] ?? '';

if ($username === 'na5thapr' && $password === 'sws01187') {
    $_SESSION['user'] = $username;
    header('Location: welcome.php');
    exit();
} else {
    header('Location: login.html?error=1');
    exit();
}
?>
