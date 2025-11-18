<?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'elections_db';
    $port = 3307;

    $connection = new mysqli("$servername", "$username", "$password", "$database", $port);
    if($connection->connect_error) {
        die("ConnectionFailed:" .$connection->$connect_error);
    }
?>