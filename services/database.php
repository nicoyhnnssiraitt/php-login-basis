<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "users-data";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if (!$db) {
    die("DB ERROR: " . mysqli_connect_error());
}
?>
