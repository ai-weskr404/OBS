<?php

$sName = "localhost";

$uName = "root";

$pass = "";

$db_name = "online_bookstore_system";

try {
    $conn = new PDO("mysql:host=$sName;dbname=$db_name", $uName, $pass);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed : ". $e->getMessage();
}