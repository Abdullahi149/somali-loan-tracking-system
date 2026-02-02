[4:50 PM, 2/1/2026] ABDULLAHI MOHAMUD: <?php 
require_once '../config/db.php'; 
checkLogin();

$lid = isset($_GET['loan']) ? (int)$_GET['loan'] : 0;

if(isset($_POST['p'])){
    $a = (float)$_POST['a']; 
    
    // SECURITY: Use prepared statements
    // Insert repayment
    $stmt = $mysqli->prepare("INSERT INTO repayments(loan_id, amount, payment_date) VALUES(?, ?, CURDATE())");
    $stmt->bind_param("id", $lid, $a);
    $stmt->execute();
    
    // Update loan balance
    $stmt = $mysqli->prepare("UPDATE loans SET balance = balance - ? WHERE id = ?");
    $stmt->bind_param("di", $a, $lid);
    $stmt->execute();
    
    header("Location: customers.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="customers.php" class="btn">← Back to Customers</a>
    </nav>
    
    <h2>Record Payment</h2>
    
    <form method="post">
        <input name="a" type="number" placeholder="Payment Amount" required min="0.01" step="0.01">
        <button name="p" class="btn">Submit Payment</button>
    </form>
</div>
</body>
</html>
[4:53 PM, 2/1/2026] ABDULLAHI MOHAMUD: <?php 
require_once '../config/db.php'; 
checkLogin();

$lid = isset($_GET['loan']) ? (int)$_GET['loan'] : 0;

if(isset($_POST['p'])){
    $a = (float)$_POST['a']; 
    
    // SECURITY: Use prepared statements
    // Insert repayment
    $stmt = $mysqli->prepare("INSERT INTO repayments(loan_id, amount, payment_date) VALUES(?, ?, CURDATE())");
    $stmt->bind_param("id", $lid, $a);
    $stmt->execute();
    
    // Update loan balance
    $stmt = $mysqli->prepare("UPDATE loans SET balance = balance - ? WHERE id = ?");
    $stmt->bind_param("di", $a, $lid);
    $stmt->execute();
    
    header("Location: customers.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="customers.php" class="btn">← Back to Customers</a>
    </nav>
    
    <h2>Record Payment</h2>
    
    <form method="post">
        <input name="a" type="number" placeholder="Payment Amount" required min="0.01" step="0.01">
        <button name="p" class="btn">Submit Payment</button>
    </form>
</div>
</body>
</html>