<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");

if (!$conn) {
  die("Database connection failed");
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin 
        WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
  $_SESSION['admin'] = $username;
  header("Location: dashboard.php");
} else {
  echo "<script>alert('Invalid Username or Password');</script>";
  echo "<script>window.location='index.html';</script>";
}
?>
