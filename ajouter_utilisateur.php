<head>
    <style>
      
        
        .error-message {
            background-color: #dc3545; 
            color: white;
            padding: 10px;
            margin: 15px 0;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>

<?php
require_once('connect.php');
$connexion = connect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $motDePasse = $_POST['motDePasse'];
    $rolee = $_POST['rolee'];
    $hd = $_POST["hd"];
    $job = $_POST["job"];

    // Gestion de l'image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];
        $uploadDir = 'uploads/';
        $imagePath = $uploadDir . basename($imageName);

        if (move_uploaded_file($imageTmpName, $imagePath)) {
            $image = $imagePath; // Chemin de l'image dans la base de données
        } else {
            $image = null;
        }
    } else {
        $image = null; // Si aucune image n'est fournie
    }

    $checkEmailQuery = "SELECT COUNT(*) FROM utilisateur WHERE email = :email";
    $stmtCheckEmail = $connexion->prepare($checkEmailQuery);
    $stmtCheckEmail->bindParam(':email', $email);
    $stmtCheckEmail->execute();

    if ($stmtCheckEmail->fetchColumn() > 0) {
        echo "<h3 class='error-message'>Cet email est déjà utilisé. Veuillez en choisir un autre.</h3>";
    } else {
        $req = "INSERT INTO utilisateur (nom, email, motDePasse, rolee, hire_date, image, job) 
                VALUES (:nom, :email, :motDePasse, :rolee, :hd, :image, :job)";
        $stmt = $connexion->prepare($req);

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':motDePasse', $motDePasse);
        $stmt->bindParam(':rolee', $rolee);
        $stmt->bindParam(':hd', $hd);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':job', $job);

        if ($stmt->execute()) {
            header("Location: liste.php"); 
        } else {
            echo "<h3 class='error-message'>Erreur lors de l'ajout de l'utilisateur.</h3>";
        }
    }
}

?>
