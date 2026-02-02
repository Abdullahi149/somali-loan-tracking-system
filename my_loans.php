<?php 
require_once '../config/db.php'; checkLogin();
$user = $_SESSION['user']['username'];
$res = $mysqli->query("SELECT l.* FROM loans l JOIN customers c ON l.customer_id = c.id WHERE c.name = '$user'");
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../style.css"></head><body>
<div class="container"><nav><span>Welcome <?php echo $user; ?></span><a href="../auth/logout.php">Logout</a></nav>
<h2>My Statement</h2><table><tr><th>Date</th><th>Balance</th><th>Status</th></tr>
<?php while($r = $res->fetch_assoc()){ echo "<tr><td>{$r['start_date']}</td><td>\${$r['balance']}</td><td>{$r['status']}</td></tr>"; } ?>
</table></div></body></html>