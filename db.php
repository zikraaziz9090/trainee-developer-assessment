<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
$conn = pg_connect(
    "host=127.0.0.1 port=5432 dbname='MY SQL ' user=postgres password=zikra9125"
);

if (!$conn) {
    die("Database connection failed: " . pg_last_error());
}

echo "Database connected successfully!";

?>