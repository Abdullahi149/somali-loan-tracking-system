<?php
error_reporting(E_ALL);  
ini_set('display_errors', 1);  
session_start();
$mysqli = new mysqli("localhost", "root", "", "loan_db");
if ($mysqli->connect_error) { die("DB Error"); }

function checkLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}
?>