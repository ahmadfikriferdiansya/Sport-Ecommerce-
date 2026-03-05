<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "e-commerce-skl";

$conn = mysqli_connect("localhost", "root", "", "e-commerce-skl");
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Global admin identity used for privileged actions
if (!defined('ADMIN_EMAIL')) {
    define('ADMIN_EMAIL', 'ahmmadfikri32@gmail.com');
}
?>
