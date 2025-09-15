<?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'trainer_management';
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    echo "connection fail";
}
?>