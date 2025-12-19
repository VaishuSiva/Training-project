<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");
if(!$conn){ die("Database connection failed"); }

$id = $_GET['id'];
$sql = "SELECT * FROM computers WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $pc_number = $_POST['pc_number'];
    $lab_name = $_POST['lab_name'];
    $processor = $_POST['processor'];
    $ram = $_POST['ram'];
    $status = $_POST['status'];

    $update_sql = "UPDATE computers SET pc_number='$pc_number', lab_name='$lab_name', processor='$processor', ram='$ram', status='$status' WHERE id=$id";
    mysqli_query($conn, $update_sql);
    echo "<script>alert('Computer Updated Successfully'); window.location='view_computers.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Computer</title>
    <style>
        body{font-family: Arial; background:#f0f2f5; padding:30px;}
        form{background:white; padding:20px; border-radius:10px; max-width:400px; margin:auto; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        input, select{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
        button{width:100%; padding:10px; background:#ffa500; color:white; border:none; border-radius:5px; cursor:pointer;}
        button:hover{background:#e59400;}
        a{display:block; text-align:center; margin-top:10px; text-decoration:none; color:#667eea;}
    </style>
</head>
<body>
    <form method="post">
        <h2>Edit Computer</h2>
        <input type="text" name="pc_number" value="<?php echo $row['pc_number']; ?>" required>
        <input type="text" name="lab_name" value="<?php echo $row['lab_name']; ?>" required>
        <input type="text" name="processor" value="<?php echo $row['processor']; ?>">
        <input type="text" name="ram" value="<?php echo $row['ram']; ?>">
        <select name="status">
            <option value="Working" <?php if($row['status']=='Working') echo 'selected'; ?>>Working</option>
            <option value="Not Working" <?php if($row['status']=='Not Working') echo 'selected'; ?>>Not Working</option>
        </select>
        <button type="submit" name="update">Update Computer</button>
        <a href="view_computers.php">Back to View Computers</a>
    </form>
</body>
</html>
