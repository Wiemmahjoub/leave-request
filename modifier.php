<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}


$connexion = connect();


if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

   
    $stmt = $connexion->prepare("SELECT * FROM conges WHERE id = :id AND user_id = :user_id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $_SESSION['id'], PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $conge = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "<p class='echec'>Vous n'êtes pas autorisé à modifier ce congé ou il n'existe pas.</p>";
        exit;
    }
} else {
    echo "<p class='echec'>Aucun ID de congé fourni.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dateDebut = $_POST['date_debut'];
    $dateFin = $_POST['date_fin'];
    $motif = htmlspecialchars($_POST['motif'], ENT_QUOTES, 'UTF-8');

    // Validation des dates
    if (strtotime($dateDebut) > strtotime($dateFin)) {
        echo "<p class='echec'>La date de début ne peut pas être après la date de fin.</p>";
    } else {
        // Mettre à jour les informations du congé
        $updateStmt = $connexion->prepare("UPDATE conges SET date_debut = :date_debut, date_fin = :date_fin, motif = :motif WHERE id = :id AND user_id = :user_id");
        $updateStmt->bindParam(':date_debut', $dateDebut, PDO::PARAM_STR);
        $updateStmt->bindParam(':date_fin', $dateFin, PDO::PARAM_STR);
        $updateStmt->bindParam(':motif', $motif, PDO::PARAM_STR);
        $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
        $updateStmt->bindParam(':user_id', $_SESSION['id'], PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            $message = "Le congé a été mis à jour avec succès.";
            $messageClass = "succes";
        } else {
            $message = "Une erreur s'est produite lors de la mise à jour.";
            $messageClass = "echec";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Congé</title>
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
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .echec {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input, textarea, button {
            margin: 10px 0;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background-color: #5cb85c;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        button:hover {
            background-color: #4cae4c;
            transform: scale(1.05);
        }
        a{
            text-decoration:none;
            font-style:italic;
            font-size:20px;
            color:black;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($message)): ?>
            <div class="<?php echo $messageClass; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <h1>Modifier Congé</h1>
        <form method="POST">
            <label for="date_debut">Date de début</label>
            <input type="date" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($conge['date_debut'], ENT_QUOTES, 'UTF-8'); ?>" required>

            <label for="date_fin">Date de fin</label>
            <input type="date" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($conge['date_fin'], ENT_QUOTES, 'UTF-8'); ?>" required>

            <label for="motif">Motif</label>
            <textarea id="motif" name="motif" rows="4" required><?php echo htmlspecialchars($conge['motif'], ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Mettre à jour</button>
        </form>
        <a href="congeemploye.php">Retour</a>
    </div>
</body>
</html>
