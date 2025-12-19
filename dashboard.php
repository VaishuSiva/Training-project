<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab_management_db");
if(!$conn){ die("Database connection failed"); }

// Total PCs
$total_sql = "SELECT COUNT(*) as total FROM computers";
$total_res = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_res);
$total_pcs = $total_row['total'];

// Working PCs
$working_sql = "SELECT COUNT(*) as working FROM computers WHERE status='Working'";
$working_res = mysqli_query($conn, $working_sql);
$working_row = mysqli_fetch_assoc($working_res);
$working_pcs = $working_row['working'];

// Not Working PCs
$notworking_sql = "SELECT COUNT(*) as notworking FROM computers WHERE status='Not Working'";
$notworking_res = mysqli_query($conn, $notworking_sql);
$notworking_row = mysqli_fetch_assoc($notworking_res);
$notworking_pcs = $notworking_row['notworking'];

// Pending Issues (optional)
$pending_sql = "SELECT COUNT(*) as pending FROM computers WHERE status='Not Working'";
$pending_res = mysqli_query($conn, $pending_sql);
$pending_row = mysqli_fetch_assoc($pending_res);
$pending_issues = $pending_row['pending'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Management Dashboard</title>
    <style>
        body{font-family: Arial; background:#f0f2f5; margin:0;}
        .header{background:#667eea; color:white; padding:20px; text-align:center;}
        .container{display:flex; padding:20px; gap:20px; flex-wrap:wrap;}
        .card{background:white; flex:1; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center; min-width:150px;}
        .card h2{margin:0; font-size:2em; color:#667eea;}
        .card p{margin:10px 0 0 0; color:#555;}
        .logout{position:absolute; top:20px; right:20px; background:#f44336; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; text-decoration:none;}
        .logout:hover{background:#d32f2f;}
        a.button{display:block; text-align:center; margin:20px auto; padding:10px 20px; background:#5a67d8; color:white; border-radius:5px; text-decoration:none; width:150px;}
    </style>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="header">
        <h1>Computer Lab Management Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION['admin']; ?></p>
    </div>

    <a href="logout.php" class="logout">Logout</a>

    <div class="container">
        <div class="card">
            <h2><?php echo $total_pcs; ?></h2>
            <p>Total PCs</p>
        </div>
        <div class="card">
            <h2><?php echo $working_pcs; ?></h2>
            <p>Working PCs</p>
        </div>
        <div class="card">
            <h2><?php echo $notworking_pcs; ?></h2>
            <p>Not Working PCs</p>
        </div>
        <div class="card">
            <h2><?php echo $pending_issues; ?></h2>
            <p>Pending Issues</p>
        </div>
    </div>
    <a href="add_computer.php" class="button">Add Computer</a>
    <a href="view_computers.php" class="button">View Computers</a>
	<div style="max-width:600px; margin:40px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
    <h3 style="text-align:center;">PC Status Chart</h3>
    <canvas id="pcChart"></canvas>
    </div>
	<script>
    const ctx = document.getElementById('pcChart').getContext('2d');
    const pcChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Working PCs', 'Not Working PCs'],
            datasets: [{
                label: 'PC Status',
                data: [<?php echo $working_pcs; ?>, <?php echo $notworking_pcs; ?>],
                backgroundColor: ['#4CAF50', '#f44336'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'PC Status Overview'
                }
            }
        }
    });
</script>

</body>
</html>
