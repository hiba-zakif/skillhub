<?php
require_once './config/db.php';

$categories = $pdo->query("SELECT * from categories;")->fetchAll(PDO::FETCH_ASSOC);
?>