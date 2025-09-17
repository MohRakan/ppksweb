<?php
$host = "localhost";
$dbname = "latihan";
$username = "root";
$password = "";

$mysqli = new mysqli(
    hostname: $host,
    username: $username, 
    password: $password, 
    database: $dbname); 
    if ($mysqli->connect_error) {
        die("Database connection error". $mysqli->connect_error);
    }

    return $mysqli;
