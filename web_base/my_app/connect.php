<?php
// legacy codes
session_start();
$servername = "localhost";
$server_user = "root";
$server_pass = "";
$dbname = "RNAseqToolKit";
# $name = $_SESSION['name'];
# $role = $_SESSION['role'];
$conn = new mysqli($servername, $server_user, $server_pass, $dbname);
if ($conn -> connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
