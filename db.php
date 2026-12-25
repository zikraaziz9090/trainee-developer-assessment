<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
$password = getenv("DB_PASSWORD");

$conn = pg_connect("host=localhost port=5432 dbname='MY SQL' user=postgres password='$password'");

if (!$conn) {
    die("Database connection failed: " . pg_last_error());
}

echo "Database connected successfully!";

?>
