<?php
require 'constants.php';

// Create DB connection
$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
$connection = mysqli_connect("localhost", "username", "password", "database");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully!";
}
