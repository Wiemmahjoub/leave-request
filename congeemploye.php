<?php
session_start();
require_once('connect.php');
if(!isset($_SESSION["id"])){
    header("location: login.html");
    exit();
}
$connexion = connect();

if ($_SERVER["REQUEST_METHOD"] === "POST" && $connexion) {
    $userId = intval($_POST["user_id"]);
    $dateDebut = $_POST["date_debut"];
    $dateFin = $_POST["date_fin"];
    $motif = htmlspecialchars($_POST["motif"], ENT_QUOTES, 'UTF-8');

    if (strtotime($dateDebut) > strtotime($dateFin)) {
        echo "<p class='echec'>La date de début ne peut pas être après la date de fin.</p>";
        exit;
    }

    $stmt = $connexion->prepare("INSERT INTO conges (user_id, date_debut, date_fin, motif) VALUES (:user_id, :date_debut, :date_fin, :motif)");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':date_debut', $dateDebut, PDO::PARAM_STR);
    $stmt->bindParam(':date_fin', $dateFin, PDO::PARAM_STR);
    $stmt->bindParam(':motif', $motif, PDO::PARAM_STR);

   
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Demande de congé soumise avec succès.";
    } else {
        $_SESSION['error_message'] = "Erreur lors de la soumission de la demande.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Congé</title>
    <style>
body {
    background: linear-gradient(135deg, #2b5876, #4e4376);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    overflow-x: hidden;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Conteneur principal */
.container, .user-info {
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
    padding: 30px;
    width: 90%;
    max-width: 800px;
    margin: 20px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Titre et texte utilisateur */
.user-info h2, .user-info h3 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

.user-info p {
    color: #666;
    font-size: 14px;
    margin: 5px 0;
}

/* Mise en forme des cartes pour la liste des congés */
#conge-list {
    margin-top: 30px;
}

.card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px;
    margin-bottom: 25px;
    background-color: #f8f8f8;
    border-radius: 15px;
    box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0px 15px 40px rgba(0, 0, 0, 0.2);
}

.card img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    margin-bottom: 20px;
    border: 3px solid #f0f0f0;
    object-fit: cover;
}

.card-content {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.card p {
    font-size: 14px;
    color: #555;
    margin: 5px 0;
}

/* Actions de la carte */
.card .actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.card .btn {
    padding: 8px 18px;
    font-size: 14px;
    color: gray;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration:none;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.card .btn.edit {
    background-color: #5cb85c;
}

.card .btn.edit:hover {
    background-color: #4cae4c;
    transform: scale(1.05);
}

.card .btn.delete {
    background-color: #d9534f;
}

.card .btn.delete:hover {
    background-color: #c9302c;
    transform: scale(1.05);
}

/* Formulaire amélioré */
form {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 30px;
}

/* Étiquettes et champs de formulaire */
form label {
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

form input, form select, form textarea {
    padding: 12px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    transition: all 0.3s ease;
}

form input:focus, form select:focus, form textarea:focus {
    border-color: #4e4376;
    outline: none;
    box-shadow: 0 0 10px rgba(78, 67, 118, 0.3);
}

form button {
    background-color: #4e4376;
    color: white;
    font-size: 16px;
    font-weight: bold;
    border: none;
    padding: 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

form button:hover {
    background-color: #2b5876;
    transform: scale(1.02);
}

/* Menu latéral animé */
.menu {
    position: fixed;
    top: 0;
    right: -300px;
    width: 250px;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.95);
    box-shadow: -4px 0 20px rgba(0, 0, 0, 0.2);
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    transition: right 0.3s ease;
    backdrop-filter: blur(10px);
    z-index: 1000;
}

.menu.active {
    right: 0;
}

.menu-item {
    padding: 12px;
    background-color: #f4f4f4;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.menu-item:hover {
    background-color: #eee;
    transform: translateX(5px);
}

/* Indicateur de notification */
.notification-badge {
    background-color: #ff4757;
    color: white;
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 50%;
    margin-left: 10px;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Bouton du menu */
#menu-button {
    position: fixed;
    top: 20px;
    left: 0px;
    background-color: #4e4376;
    color: white;
    border: none;
    border-radius: 50%;
    padding: 15px;
    font-size: 20px;
    cursor: pointer;
    z-index: 1000;
    transition: all 0.3s ease;
}

#menu-button:hover {
    background-color: #2b5876;
    transform: scale(1.1);
}

    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    


    <div class="user-info">
        <h2>Votre Information</h2>
        <p><strong>Nom :</strong> <?php echo htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Email :</strong> <?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Rôle :</strong> <?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?></p>

        <h3>Liste de vos Congés</h3>
        <div id="conge-list">
            <?php
           
            $stmt = $connexion->prepare("SELECT id, date_debut, date_fin, motif FROM conges WHERE user_id = :id and statut='En attente'");
            $stmt->execute([':id' => $_SESSION['id']]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
              
                $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                $dateDebut = htmlspecialchars($row['date_debut'], ENT_QUOTES, 'UTF-8');
                $dateFin = htmlspecialchars($row['date_fin'], ENT_QUOTES, 'UTF-8');
                $motif = htmlspecialchars($row['motif'], ENT_QUOTES, 'UTF-8');
                $nomEmploye = htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8');
                $img = htmlspecialchars($_SESSION['img'], ENT_QUOTES, 'UTF-8');               
                echo "<div class='card'>
                        <img src='$img' alt='User Image'>
                        <div class='card-content'>
                            <p><strong>Du:</strong> $dateDebut</p>
                            <p><strong>Au:</strong> $dateFin</p>
                            <p><strong>Motif:</strong> $motif</p>
                            <a href='modifier.php?id=$id' class='btn'>Modifier</a>
                            <a href='supprimer.php?id=$id' class='btn delete'>Supprimer</a>
                        </div>
                    </div>";
            }
            ?>
        </div>
    </div>
        </div>
    <div class="container">
        <h1>Demande de Congé</h1>
        <form method="POST" >
            <label for="user_id">Utilisateur</label>
            <select name="user_id" id="user_id" required>
                <?php
                if ($_SESSION['role'] === 'Administrateur') {
                    $stmt = $connexion->query("SELECT id, nom FROM utilisateur");
                } else {
                    $stmt = $connexion->prepare("SELECT id, nom FROM utilisateur WHERE id = :id");
                    $stmt->execute([':id' => $_SESSION['id']]);
                }

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                    $nom = htmlspecialchars($row['nom'], ENT_QUOTES, 'UTF-8');
                    echo "<option value='$id'>$nom</option>";
                }
                ?>
            </select>

            <label for="date_debut">Date de début</label>
            <input type="date" id="date_debut" name="date_debut" required>

            <label for="date_fin">Date de fin</label>
            <input type="date" id="date_fin" name="date_fin" required>

            <label for="motif">Motif</label>
            <textarea id="motif" name="motif" rows="4" required></textarea>

            <button type="submit">Soumettre</button>
        </form>

      
    </div>

    <div class="menu" id="menu">
        <div class="menu-item" onclick="notify()">Notifications</div>
        <div class="menu-item" onclick="logout()">Se déconnecter</div>
    </div>

    <button id="menu-button">☰</button>

    <script>
        const menu = document.getElementById('menu');
        const menuButton = document.getElementById('menu-button');
        const notificationBadge = document.createElement('span');
        notificationBadge.classList.add('notification-badge');
        notificationBadge.textContent = '+1';

        let hasNewNotification = true; 

        menuButton.addEventListener('click', () => {
            menu.classList.toggle('active');
            if (hasNewNotification) {
                const notificationItem = document.querySelector('.menu-item:first-child');
                if (!notificationItem.querySelector('.notification-badge')) {
                    notificationItem.appendChild(notificationBadge);
                }
            }
        });

        function notify() {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                badge.remove();
            }
            hasNewNotification = false; 
            window.location.href = 'notification.php'; // Rediriger vers la page des notifications
        }

        function logout() {
            window.location.href = 'logout.php';
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_SESSION['success_message'])): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '<?php echo $_SESSION['success_message']; ?>',
                    confirmButtonText: 'OK'
                });
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: '<?php echo $_SESSION['error_message']; ?>',
                    confirmButtonText: 'OK'
                });
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            this.querySelector('button[type="submit"]').disabled = true;
            this.submit();
        });
    </script>
</body>
</html>
