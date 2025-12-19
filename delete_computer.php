<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");
if(!$conn){ die("Database connection failed"); }

$id = $_GET['id'];
$sql = "DELETE FROM computers WHERE id=$id";
mysqli_query($conn, $sql);
header("Location: view_computers.php");
exit();
?>
