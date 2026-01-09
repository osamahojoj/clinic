<?php
session_start();
include("connected.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $docID = $_GET['id'];
    $sql = "DELETE FROM doctors WHERE docID = $docID";
    mysqli_query($conn, $sql);
}

header("Location: doctors.php");
exit();
?>