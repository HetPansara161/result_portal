<?php
$host = "sql308.infinityfree.com";
$user = "if0_40059056";
$pass = "FyPy6m3E8d";
$db   = "if0_40059056_result_portal";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>