<?php
// load environment variables
$env = parse_ini_file('/var/www/.env');

// assign DB credentials
$dbHost = $env['MYSQL_HOST'] ?? 'db';
$dbUser = $env['MYSQL_USER'] ?? 'root';
$dbPass = $env['MYSQL_ROOT_PASSWORD'] ?? '';
$dbName = $env['MYSQL_DATABASE'] ?? 'ict2216db';

// create connection
$con = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// check connection
if ($con->connect_error) {
    exit("Database connection failed: " . $con->connect_error);
}
?>