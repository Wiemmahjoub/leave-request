<?php
session_start();
require_once('connect.php');





if (isset($_POST['email']) && isset($_POST['password'])) {
    $mail = $_POST['email'];
    $mdp = $_POST['password'];
  


    $connexion = connect();
    if ($connexion) {
        $requete = "SELECT * FROM utilisateur WHERE email = :email";
        $stmt = $connexion->prepare($requete);
        $stmt->execute([':email' => $mail]);

        if ($stmt->rowCount() == 1) {
            $ligne = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($mdp == $ligne['motDePasse']) {  
                $_SESSION['id'] = $ligne['id'];
                $_SESSION['nom'] = $ligne['nom'];
                $_SESSION['email'] = $ligne['email'];
                $_SESSION['role'] = $ligne['rolee'];
                $_SESSION['dateInscription'] = $ligne['dateInscription'];
                $_SESSION['img']=$ligne['image'];
                $_SESSION['job']=$ligne['job'];
                if ($_SESSION['role'] == 'Administrateur') {
                    header("Location: adminconge.php");
                    exit();
                } else {
                    header("Location: congeemploye.php");
                    exit();
                }
            } else {
                echo "<strong>Incorrect password</strong>";
            }
        } else {
            echo "<strong>No user found with this email</strong>";
        }
    } else {
        echo "<strong>Connection failed</strong>";
    }
}
?>
