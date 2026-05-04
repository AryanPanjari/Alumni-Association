<?php
// backend/db.php
$servername = "localhost";
$username   = "root";
$password   = "Your-DB-Password";
$dbname     = "Alumni";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}