<?php
require_once '../config/db.php';

if (isset($_POST['login'])) {
    $u = $mysqli->real_escape_string($_POST['username']);
    
    // NEW: Get user first, then verify password
    $res = $mysqli->query("SELECT * FROM users WHERE username='$u'");
    
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        
        // NEW: Verify with password_verify (secure method)
        if (password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = $user;
            $role = $_SESSION['user']['role'];
            
            if ($role == 'Admin') {
                header("Location: ../admin/dashboard.php");
            } elseif ($role == 'Manager') {
                header("Location: ../manager/customers.php");
            } else {
                header("Location: ../customer/my_loans.php");
            }
            exit;
        } else {
            $err = "Wrong password!";
        }
    } else {
        $err = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <form method="post">
        <h2>Login</h2>
        
        <?php if(isset($err)): ?>
            <p style='color:red'><?php echo $err; ?></p>
        <?php endif; ?>
        
        <input name="username" placeholder="Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button name="login" class="btn">Login</button>
    </form>
    
    <div style="margin-top: 20px; padding: 10px; background: #f5f5f5; border-radius: 5px;">
        <p><strong>Test Accounts (password for all: <em>password</em>):</strong></p>
        <p>Admin: admin</p>
        <p>Manager: manager</p>
        <p>Customer: customer</p>
    </div>
</div>
</body>
</html>