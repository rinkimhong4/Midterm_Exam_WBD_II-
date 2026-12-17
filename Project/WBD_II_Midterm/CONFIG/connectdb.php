<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$db_name = "group04db";
$port = 3306;

$connection = new mysqli(
    $servername,
    $username,
    $password,
    $db_name,
    $port
);

if ($connection->connect_error) {
    echo "Can not connect to MySQL<br>";
} else {
    return "PHP Connect to MySQL Success!<br>";
}
?>