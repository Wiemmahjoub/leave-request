<?php
require_once('connect.php');
$connexion = connect();

if ($connexion) {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        $req = "SELECT * FROM utilisateur WHERE id = :id";
        $stmt = $connexion->prepare($req);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            echo "Utilisateur non trouvé.";
            exit;
        }
    } else {
        echo "ID d'utilisateur manquant.";
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    $req_update = "UPDATE utilisateur SET nom = :nom, email = :email, rolee = :role WHERE id = :id";
    $stmt_update = $connexion->prepare($req_update);
    $stmt_update->bindParam(':nom', $nom);
    $stmt_update->bindParam(':email', $email);
    $stmt_update->bindParam(':role', $role);
    $stmt_update->bindParam(':id', $id);
    
    if ($stmt_update->execute()) {
        echo "Utilisateur modifié avec succès.";
        header("Location: liste.php");
        exit;
    } else {
        echo "Erreur lors de la modification de l'utilisateur.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2>Modifier l'Utilisateur</h2>
        
        <form action="modifier_utilisateur.php?id=<?php echo $id; ?>" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom :</label>
                <input type="text" id="nom" name="nom" class="form-control" value="<?php echo $utilisateur['nom']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $utilisateur['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Rôle :</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="Employe" <?php if ($utilisateur['rolee'] == 'Employe') echo 'selected'; ?>>Employé</option>
                    <option value="Administrateur" <?php if ($utilisateur['rolee'] == 'Administrateur') echo 'selected'; ?>>Administrateur</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </form>

        <a href="liste.php" class="btn btn-secondary mt-3">Annuler</a>
    </div>
</body>
</html>
