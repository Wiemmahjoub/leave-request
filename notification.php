<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}

$connexion = connect();

// Récupérer les messages reçus par l'utilisateur
$stmt = $connexion->prepare("
    SELECT m.contenu, m.dateEnvoi, u.nom AS expediteur 
    FROM messagerie m
    JOIN utilisateur u ON m.expediteurId = u.id
    WHERE m.destinataireId = :destinataireId
    ORDER BY m.dateEnvoi DESC
");
$stmt->bindParam(':destinataireId', $_SESSION['id'], PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
        }
        .notification {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px;
            margin-bottom: 10px;
        }
        .notification h3 {
            margin: 0;
            font-size: 16px;
            color: #333;
        }
        .notification p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .notification small {
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <h1>Notifications</h1>
    <?php if (empty($messages)): ?>
        <p>Aucune notification pour le moment.</p>
    <?php else: ?>
        <?php foreach ($messages as $message): ?>
            <div class="notification">
                <h3>De : <?php echo htmlspecialchars($message['expediteur'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($message['contenu'], ENT_QUOTES, 'UTF-8'); ?></p>
                <small>Reçu le : <?php echo htmlspecialchars($message['dateEnvoi'], ENT_QUOTES, 'UTF-8'); ?></small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>