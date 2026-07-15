<?php
$servername = "sql100.infinityfree.com"; // MySQL Hostname from InfinityFree
$username   = "if0_40329241";            // MySQL Username
$password   = "OeopNpxFkF"; // Replace with your actual MySQL password
$dbname     = "if0_40329241_st4nger";    // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
