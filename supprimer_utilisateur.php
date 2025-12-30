<?php
require_once('connect.php');
$connexion = connect();

if ($connexion) {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        
        $req_delete = "DELETE FROM utilisateur WHERE id = :id";
        $stmt_delete = $connexion->prepare($req_delete);
        $stmt_delete->bindParam(':id', $id);
        
        if ($stmt_delete->execute()) {
            echo "Utilisateur supprimé avec succès.";
            header("Location: liste.php");
            exit;
        } else {
            echo "Erreur  de la suppression .";
        }
    } else {
        echo "ID d'utilisateur manquant.";
    }
}
?>
