<?php
    $host = 'localhost';
    $user = 'root';
    $password = 'cORM58#';
    $db = 'Food_Order';

    define("DB_HOST", $host);
    define("DB_USER", $user);
    define("DB_PASS", $password);
    define("DB_NAME", $db);

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if($conn->connect_error){
        die("Connection error:" . $conn->connect_error);
    }

?>