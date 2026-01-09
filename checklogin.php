<?php
session_start();
include("connected.php");

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE name = '$user' AND password = '$pass'";
$result = mysqli_query($conn, $sql);

if (($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    $_SESSION['id']       = $row['id']; 
    $_SESSION['username'] = $row['name']; 
    $_SESSION['role']     = $row['role'];

    if ($row['role'] == 'Admin') {
        header("Location: admin_home.php");
    } else {
        header("Location: user_home.php");
    }
    exit();
} 
?>