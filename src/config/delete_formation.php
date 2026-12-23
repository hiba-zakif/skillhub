<?php
require_once "./db.php";

$id = $_POST["id"];
if(isset($id)){
    try {
        $stmt = $pdo->prepare("DELETE FROM formations WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $result = $stmt->execute();
        header('location: ../index.php');
        exit;
    } catch (\PDOException $e) {
        echo $e->getMessage() . '<BR>';
    }
    
}


?>