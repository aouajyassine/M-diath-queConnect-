<?php
require_once "config/database.php";

try{
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,DB_USER,DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo("connection reussite");
}catch(PDOException $e){
    echo "connection echoué" .$e->getMessage();
}
?>