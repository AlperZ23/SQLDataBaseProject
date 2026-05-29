<?php
declare(strict_types=1);

function db_connect(): mysqli
{
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'clash_royale';

    $mysqli = new mysqli($host, $user, $pass, $name);
    if ($mysqli->connect_errno) {
        throw new RuntimeException('DB connection failed: ' . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
