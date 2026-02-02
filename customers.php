<?php 
require_once '../config/db.php'; checkLogin();
if(isset($_POST['add'])){
    $nid = $_POST['nid']; 
    $n = $_POST['name']; 
    $p = $_POST['phone']; 
    $h = $_POST['house']; 
    $d = $_POST['dep'];
    
    // NEW: Prepared statement to prevent SQL injection
    $stmt = $mysqli->prepare("INSERT INTO customers(national_id,name,phone,house_address,deposit) VALUES(?,?,?,?,?)");
    $stmt->bind_param("ssssd", $nid, $n, $p, $h, $d);
    $stmt->execute();
    $stmt->close();
}
$s = $_GET['s'] ?? '';
$res = $mysqli->query("SELECT * FROM customers WHERE name LIKE '%$s%' OR national_id LIKE '%$s%'");
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../style.css"></head><body>
<div class="container"><nav><div><a href="customers.php">Customers</a> <a href="../admin/dashboard.php">Stats</a></div><a href="../auth/logout.php">Logout</a></nav>
<form method="GET"><input name="s" placeholder="Search..."><button class="btn">Search</button></form>
<form method="post">
<input name="nid" placeholder="National ID" required><input name="name" placeholder="Name" required>
<input name="phone" placeholder="Phone"><input name="house" placeholder="House"><input name="dep" placeholder="Deposit">
<button name="add" class="btn">Register</button></form>
<table><tr><th>ID</th><th>Name</th><th>House</th><th>Action</th></tr>
<?php while($r = $res->fetch_assoc()){ echo "<tr><td>{$r['national_id']}</td><td>{$r['name']}</td><td>{$r['house_address']}</td><td><a href='loans.php?id={$r['id']}' class='btn'>Loans</a></td></tr>"; } ?>
</table></div></body></html>