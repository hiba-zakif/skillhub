<?php

$dsn = "mysql:host=mysql;dbname=skillhub_db;port=3306";
$username= "root";
$password="root";


try {
    $pdo = new PDO($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $err){
    echo "Erreur : " . $err->getMessage();
}

?>