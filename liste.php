<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        <style>
    body {
        background-color: #000;
        color: #FFA500;
    }
    .text-orange {
        color: #FFA500;
    }
    .bg-dark {
        background-color: #000;
    }
    .border-orange {
        border: 2px solid #FFA500;
    }
    .btn-orange {
        background-color: #FFA500;
        color: #000;
        border: none;
    }
    .btn-orange:hover {
        background-color: #FF7F00;
    }
    .card-img-top {
        border: 2px solid #FFA500;
    }


        body {
            background-color: #000;
            color: #FFA500;
        }
        h2, h3 {
            color: #FFA500;
        }
        .btn-orange {
            background-color: #FFA500;
            color: #000;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
        }
        .btn-orange:hover {
            background-color: #FF7F00;
        }
        table {
            background-color: #000;
            color: #FFA500;
        }
        th, td {
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #333;
        }
        a {
            color: #FFA500;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .grand{
        font-size: 20px;
        }
    </style>
</head>
<body>

<?php
session_start(); 

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}

?>


<div class="container py-5">
    <h2 class="text-center mb-4">Gestion des Employeurs</h2>

    <h3>Ajouter un Nouvel employeur</h3>
    <form action="ajouter_utilisateur.php" method="post" enctype="multipart/form-data" class="mb-5">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" id="nom" name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email :</label>
        <input type="email" id="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="motDePasse" class="form-label">Mot de Passe :</label>
        <input type="password" id="motDePasse" name="motDePasse" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Rôle :</label>
        <select id="role" name="rolee" class="form-control" required>
            <option value="#">choisir...</option>
            <option value="Employe">Employé</option>
            <option value="Administrateur">Administrateur</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="hd" class="form-label">Date d'embauche :</label>
        <input type="date" id="hd" name="hd" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Image de profil :</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label for="job" class="form-label">Poste/Job :</label>
        <input type="text" id="job" name="job" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-orange">Ajouter l'Utilisateur</button>
</form>


    <hr class="border border-orange my-4">

    <h3>Utilisateurs Créés</h3>
    
<?php
require_once('connect.php');
$connexion = connect();

if ($connexion) {
    echo "Connected";
    

    $req = "SELECT * FROM utilisateur";
    $resultat = $connexion->query($req);

    if ($resultat->rowCount() > 0) {
        echo '<div class="row row-cols-1 row-cols-md-3 g-4">'; // Grille responsive Bootstrap
    
        while ($ligne = $resultat->fetch(PDO::FETCH_ASSOC)) {
            echo '<div class="col">'; // Colonne pour chaque card
            echo '<div class="card h-100 text-center bg-dark text-orange border-orange">'; // Card stylée
            echo '<img src="' . htmlspecialchars($ligne['image']) . '" class="card-img-top rounded-circle mx-auto mt-3" alt="Profil" style="width: 100px; height: 100px; object-fit: cover;">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title">' . htmlspecialchars($ligne['nom']) . '</h5>';
            echo '<p class="card-text"><strong>Email:</strong> ' . htmlspecialchars($ligne['email']) . '</p>';
            echo '<p class="card-text"><strong>Rôle:</strong> ' . htmlspecialchars($ligne['rolee']) . '</p>';
            echo '<p class="card-text"><strong>Job:</strong> ' . htmlspecialchars($ligne['job']) . '</p>';
            echo '</div>';
            echo '<div class="card-footer d-flex justify-content-around">';
            echo '<a href="modifier_utilisateur.php?id=' . $ligne['id'] . '" class="btn btn-orange btn-sm">Modifier</a>';
            echo '<form action="supprimer_utilisateur.php" method="post" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer cet utilisateur ?\')">';
            echo '<input type="hidden" name="id" value="' . $ligne['id'] . '">';
            echo '<button type="submit" class="btn btn-danger btn-sm">Supprimer</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    
        echo '</div>'; // Fin de la grille
    } else {
        echo "<p class='text-center text-orange'>Aucun utilisateur trouvé.</p>";
    }
    
} else {
    echo "Problème de connexion";
}
?>

<a href="adminconge.php" class="back-btn">
        <i class="fas fa-arrow-left"></i><strong class="grand"><-</strong>Retour à l'accueil
    </a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
