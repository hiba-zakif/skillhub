<?php
require_once './config/db.php';

$formateurs = $pdo->query("SELECT * from formateur;")->fetchAll(PDO::FETCH_ASSOC);
?>