<?php 
require_once '../config/db.php'; 
checkLogin();

// CHANGED: Removed +20 from calculation to be truly interest-free
$f = $mysqli->query("SELECT SUM(amount) as tot FROM loans")->fetch_assoc();
$b = $mysqli->query("SELECT SUM(balance) as bal FROM loans")->fetch_assoc();
$coll = ($f['tot'] ?? 0) - ($b['bal'] ?? 0);
$per = $f['tot'] > 0 ? ($coll / $f['tot']) * 100 : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Dashboard</title>
</head>
<body>
<div class="container">
    <nav>
        <div>
            <a href="../manager/customers.php">Management</a>
        </div>
        <a href="../auth/logout.php">Logout</a>
    </nav>
    
    <h2>Recovery Progress Dashboard</h2>
    
    <!-- CHANGED: Updated label -->
    <p><strong>Total Loan Amount:</strong> $<?php echo number_format($f['tot'], 2); ?></p>
    <p><strong>Outstanding Balance:</strong> $<?php echo number_format($b['bal'], 2); ?></p>
    
    <div style="background:#eee; height:20px; border-radius:5px; margin:10px 0;">
        <div style="background:green; height:100%; width:<?php echo $per; ?>%; border-radius:5px;"></div>
    </div>
    
    <p><strong>Recovery Rate:</strong> <?php echo round($per, 1); ?>%</p>
    
    <!-- ADDED: Simple report link -->
    <a href="report.php" class="btn">View Loan Report</a>
</div>
</body>
</html>