<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");
if(!$conn){ die("Database connection failed"); }

$sql = "SELECT * FROM computers";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Computers</title>
    <style>
        body{font-family: Arial; background:#f0f2f5; padding:30px;}
        table{width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden;}
        th, td{padding:10px; text-align:left; border-bottom:1px solid #ddd;}
        th{background:#667eea; color:white;}
        a{color:#667eea; text-decoration:none;}
        a.delete{color:#f44336;}
        a.edit{color:#ffa500;}
        .back{display:block; margin:20px 0; text-decoration:none; color:#667eea;}
    </style>
</head>
<body>
    <h2>All Computers</h2>
    <a href="dashboard.php" class="back">Back to Dashboard</a>
    <input type="text" id="searchInput" placeholder="Search by PC / Lab Name..." style="margin-bottom:10px; padding:5px; width:100%;">

<script>
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('keyup', function(){
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('table tr');
        rows.forEach((row, index)=>{
            if(index === 0) return; // skip header
            const cells = row.getElementsByTagName('td');
            let match = false;
            for(let i=1;i<3;i++){
                if(cells[i].innerText.toLowerCase().includes(filter)){
                    match = true;
                    break;
                }
            }
            row.style.display = match ? '' : 'none';
        });
    });
</script>

	<table>
        <tr>
            <th>ID</th>
            <th>PC Number</th>
            <th>Lab Name</th>
            <th>Processor</th>
            <th>RAM</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['pc_number']; ?></td>
            <td><?php echo $row['lab_name']; ?></td>
            <td><?php echo $row['processor']; ?></td>
            <td><?php echo $row['ram']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a href="edit_computer.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a> |
                <a href="delete_computer.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
