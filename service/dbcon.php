<?php
date_default_timezone_set('Asia/Manila');
header("Content-type: text/html; charset=UTF-8");

// $servername = "127.0.0.1";
// $username   = "root";
// $password   = "123456f@";
// $dbname     = "db_it_ticketing";

$servername = "172.30.5.8";
$username   = "root";
$password   = "@@3metree6@@";
$dbname     = "db_it_ticketing";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set connection charset to utf8mb4
if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set utf8mb4: " . $conn->error);
}
