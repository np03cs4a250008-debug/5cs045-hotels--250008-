<?php
// php -S on your computer: connect through the database tunnel
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1';
    $port = 3307;
} else {
    // on the server
    $host = 'localhost';
    $port = null;
}

$db = 'np03cs4a250008'; // your username
$user = 'np03cs4a250008';
$pass = '3FHu4DTkauVBJd'; // from your login email
$charset = 'utf8mb4';

$dsn = "mysql:host=$host";
if ($port !== null) {
    $dsn .= ";port=$port";
}
$dsn .= ";dbname=$db;charset=$charset";