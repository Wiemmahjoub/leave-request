<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Administrateur') {
    header("Location: login.html");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $connexion = connect();

    // Mettre à jour le statut de la demande de congé à "Refusé"
    $stmt = $connexion->prepare("UPDATE conges SET statut = 'Refusé' WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Récupérer l'ID de l'utilisateur associé à la demande de congé
    $stmtUser = $connexion->prepare("SELECT user_id FROM conges WHERE id = :id");
    $stmtUser->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtUser->execute();
    $userId = $stmtUser->fetchColumn();

    // Insérer un message dans la table messagerie
    $message = "Votre demande de congé a été refusée.";
    $stmtMessage = $connexion->prepare("INSERT INTO messagerie (contenu, expediteurId, destinataireId) VALUES (:contenu, :expediteurId, :destinataireId)");
    $stmtMessage->bindParam(':contenu', $message, PDO::PARAM_STR);
    $stmtMessage->bindParam(':expediteurId', $_SESSION['id'], PDO::PARAM_INT);
    $stmtMessage->bindParam(':destinataireId', $userId, PDO::PARAM_INT);
    $stmtMessage->execute();

    // Rediriger vers la page de gestion des congés
    header("Location: adminconge.php");
    exit;
} else {
    // Si aucun ID n'est fourni, rediriger vers la page de gestion des congés
    header("Location: adminconge.php");
    exit;
}
?>