<?php
$servername = "localhost";
$username   = "root";   // change if you set a password for root
$password   = "";       // set this if your MySQL root has a password
$dbname     = "gsohelpdesk"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
