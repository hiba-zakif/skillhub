<?php
require_once './config/db.php';

$stmt = $pdo->query("SELECT formations.* , categories.nom as nom_categories , formateur.nom as nom_formateur FROM formations INNER JOIN formateur ON formations.id_formateur = formateur.id INNER JOIN categories ON formations.id_categorie = categories.id;")->fetchAll(PDO::FETCH_ASSOC);
?>