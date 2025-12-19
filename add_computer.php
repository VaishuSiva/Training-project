<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");
if(!$conn){ die("Database connection failed"); }

if(isset($_POST['submit'])){
    $pc_number = $_POST['pc_number'];
    $lab_name = $_POST['lab_name'];
    $processor = $_POST['processor'];
    $ram = $_POST['ram'];
    $status = $_POST['status'];

    $sql = "INSERT INTO computers (pc_number, lab_name, processor, ram, status) 
            VALUES ('$pc_number','$lab_name','$processor','$ram','$status')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Computer Added Successfully'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Computer</title>
    <style>
        body{font-family: Arial; background:#f0f2f5; padding:30px;}
        form{background:white; padding:20px; border-radius:10px; max-width:400px; margin:auto; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        input, select{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
        button{width:100%; padding:10px; background:#667eea; color:white; border:none; border-radius:5px; cursor:pointer;}
        button:hover{background:#5a67d8;}
        a{display:block; text-align:center; margin-top:10px; text-decoration:none; color:#667eea;}
    </style>
</head>
<body>
    <form method="post">
        <h2>Add New Computer</h2>
        <input type="text" name="pc_number" placeholder="PC Number" required>
        <input type="text" name="lab_name" placeholder="Lab Name" required>
        <input type="text" name="processor" placeholder="Processor">
        <input type="text" name="ram" placeholder="RAM">
        <select name="status">
            <option value="Working">Working</option>
            <option value="Not Working">Not Working</option>
        </select>
        <button type="submit" name="submit">Add Computer</button>
        <a href="dashboard.php">Back to Dashboard</a>
    </form>
</body>
</html>
