<?php
// Database connection settings
$host = "sql208.infinityfree.com";
$username = "if0_42107952";
$password = "Mphimi0512";
$database = "if0_42107952_veggietrolley";

// Connect to database
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection worked
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>