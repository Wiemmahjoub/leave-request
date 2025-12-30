<?php
session_start();
require_once('connect.php');

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}

// Connexion à la base de données
$connexion = connect();

// Vérifiez si un ID est passé dans l'URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convertir en entier pour éviter les injections SQL

    // Vérifiez si l'utilisateur a le droit de supprimer ce congé
    $stmt = $connexion->prepare("SELECT * FROM conges WHERE id = :id AND user_id = :user_id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $_SESSION['id'], PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Si le congé appartient à l'utilisateur, procédez à la suppression
        $deleteStmt = $connexion->prepare("DELETE FROM conges WHERE id = :id");
        $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($deleteStmt->execute()) {
            $message = "Le congé a été supprimé avec succès.";
            $messageClass = "succes";
        } else {
            $message = "Une erreur s'est produite lors de la suppression.";
            $messageClass = "echec";
        }
    } else {
        $message = "Vous n'êtes pas autorisé à supprimer ce congé.";
        $messageClass = "echec";
    }
} else {
    $message = "Aucun ID de congé fourni.";
    $messageClass = "echec";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Congé</title>
    <style>
        body {
            background: linear-gradient(60deg, #f7c8ff, #ffcb92, #fdff92, #c8ffc4, #92d3ff, #d3c8ff);
            background-size: 200% 200%;
            animation: gradient 5s ease infinite;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .message-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
        }
        .echec {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            background-color: #0275d8;
            transition: all 0.3s ease;
        }
        a:hover {
            background-color: #025aa5;
        }
    </style>
</head>
<body>
    <div class="message-container">
        <div class="<?php echo $messageClass; ?>">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <a href="congeemploye.php">Retour à la liste des congés</a>
    </div>
</body>
</html>
