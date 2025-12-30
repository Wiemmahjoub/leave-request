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

    $stmt = $connexion->prepare("UPDATE conges SET statut = 'Accepté' WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $stmtUser = $connexion->prepare("SELECT user_id FROM conges WHERE id = :id");
    $stmtUser->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtUser->execute();
    $userId = $stmtUser->fetchColumn();

    $message = "Votre demande de congé a été acceptée.";
    $stmtMessage = $connexion->prepare("INSERT INTO messagerie (contenu, expediteurId, destinataireId) VALUES (:contenu, :expediteurId, :destinataireId)");
    $stmtMessage->bindParam(':contenu', $message, PDO::PARAM_STR);
    $stmtMessage->bindParam(':expediteurId', $_SESSION['id'], PDO::PARAM_INT);
    $stmtMessage->bindParam(':destinataireId', $userId, PDO::PARAM_INT);
    $stmtMessage->execute();

    header("Location: adminconge.php");
    exit;
} else {
    header("Location: adminconge.php");
    exit;
}
?>