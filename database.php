<?php

$host = "localhost";
$dbname = "precious_suites";
$username = "root";
$password = "";

// Correctly pass parameters without named arguments
$mysqli = new mysqli($host, $username, $password, $dbname);

if ($mysqli->connect_errno) {
    die("Connection error: " . $mysqli->connect_error);
}

return $mysqli;