<?php
require_once './db.php';


$title = $_POST["title"];
$description = $_POST["description"];
$category = $_POST["category"];
$trainer = $_POST["trainer"];
$level = $_POST["level"];
$duration = $_POST["duration"];
$price = $_POST["price"];
$places = $_POST["places"];
$startDate = $_POST["startDate"];
$status = $_POST["status"];
$image = isset($_POST["image"]) ? $_POST["image"] : "" ;



$add = $pdo->prepare("INSERT INTO formations (intitule , description , id_categorie , id_formateur , niveau , duree_heure , prix , date_debut , nbr_place , img_url ,statut ) 
Values (:title , :description , :category , :trainer , :level , :duration , :price , :startDate , :places , :image , :status )");

$add->bindValue(':title',$title);
$add->bindValue(':description',$description);
$add->bindValue(':category',$category);
$add->bindValue(':trainer',$trainer);
$add->bindValue(':level',$level);
$add->bindValue(':duration',$duration);
$add->bindValue(':price',$price);
$add->bindValue(':places',$places);
$add->bindValue(':startDate',$startDate);
$add->bindValue(':status',$status);
$add->bindValue(':image',$image);

$add->execute();
header('location: ../index.php');

?>