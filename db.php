<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ati_inventory";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>