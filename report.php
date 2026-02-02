<?php
require_once '../config/db.php';
checkLogin();

// Simple loan report
$report = $mysqli->query("
    SELECT 
        c.name as customer,
        l.amount as original_amount,
        l.balance as outstanding,
        l.start_date,
        l.status
    FROM loans l
    JOIN customers c ON l.customer_id = c.id
    ORDER BY l.start_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Loan Report</title>
</head>
<body>
<div class="container">
    <nav>
        <a href="dashboard.php">← Back to Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
    
    <h2>Loan Report</h2>
    
    <table>
        <tr>
            <th>Customer</th>
            <th>Original Amount</th>
            <th>Outstanding</th>
            <th>Start Date</th>
            <th>Status</th>
        </tr>
        <?php while($row = $report->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['customer']); ?></td>
            <td>$<?php echo number_format($row['original_amount'], 2); ?></td>
            <td>$<?php echo number_format($row['outstanding'], 2); ?></td>
            <td><?php echo $row['start_date']; ?></td>
            <td class="status-<?php echo strtolower($row['status']); ?>">
                <?php echo $row['status']; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <button onclick="window.print()" class="btn no-print">Print Report</button>
</div>
</body>
</html>