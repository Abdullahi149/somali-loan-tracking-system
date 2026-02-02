<?php
require_once('../config/db.php');
checkLogin();

// Get customer ID safely
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get borrower name with prepared statement
$stmt = $mysqli->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$c = $result->fetch_assoc() ?? ['name' => 'Customer Not Found'];

// Record loan with prepared statement
if(isset($_POST['l'])){
    $amt = (float)$_POST['amt']; 
    $total = $amt; // Zero-Fee Logic
    
    $stmt = $mysqli->prepare("INSERT INTO loans(customer_id, amount, balance, start_date, status) VALUES(?, ?, ?, CURDATE(), 'Active')");
    $stmt->bind_param("idd", $id, $amt, $total);
    $stmt->execute();
    
    header("Location: loans.php?id=$id");
    exit();
}

// Get loan history with prepared statement
$stmt = $mysqli->prepare("SELECT * FROM loans WHERE customer_id = ? ORDER BY start_date DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$Res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Loan Management</title>
</head>
<body>
<div class="container">
    <nav>
        <a href="customers.php" class="btn">Back to Customers</a>
        <button onclick="window.print()" class="btn">Print</button>
        <a href="../auth/logout.php" class="btn">Logout</a>
    </nav>
    
    <h2>Borrower: <?php echo htmlspecialchars($c['name']); ?></h2>
    
    <form method="post" style="margin-bottom: 20px;">
        <input name="amt" type="number" placeholder="Loan Amount" required min="1" step="0.01">
        <button name="l" class="btn">Record Rent Arrears</button>
    </form>

    <h3>Loan History</h3>
    <table>
        <tr>
            <th>Date</th>
            <th>Amount</th>
            <th>Balance</th>
            <th>Status</th>
        </tr>
        <?php while($r = $Res->fetch_assoc()): ?>
        <tr>
            <td><?php echo $r['start_date']; ?></td>
            <td>$<?php echo number_format($r['amount'], 2); ?></td>
            <td>$<?php echo number_format($r['balance'], 2); ?></td>
            <td class="status-<?php echo strtolower($r['status']); ?>">
                <?php echo $r['status']; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>