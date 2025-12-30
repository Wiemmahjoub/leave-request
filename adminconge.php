<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Administrateur') {
    header("Location: login.html");
    exit;
}

$connexion = connect();

$stmtStats = $connexion->query("
    SELECT 
        (SELECT COUNT(*) FROM conges WHERE statut = 'En attente') AS total_attente,
        (SELECT COUNT(*) FROM conges WHERE statut = 'Refusé') AS total_rejete,
        (SELECT COUNT(*) FROM conges WHERE statut = 'Accepté') AS total_confirme
");
$stats = $stmtStats->fetch(PDO::FETCH_ASSOC);

$stmt = $connexion->query("
    SELECT c.id, c.date_debut, c.date_fin, c.motif, c.statut, u.nom, u.email, u.rolee
    FROM conges c
    JOIN utilisateur u ON c.user_id = u.id
    ORDER BY c.date_debut ASC
");
$conges = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Congés</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f7f6;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: #fff;
            height: 100vh;
            transition: width 0.3s;
            position: fixed;
            overflow-y: auto;
        }
        .sidebar.collapsed {
            width: 60px;
        }
        .sidebar-header {
            padding: 20px;
            text-align: center;
            background: #1a252f;
        }
        .sidebar-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .sidebar-header h3 {
            margin: 0;
            font-size: 18px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .sidebar-menu li {
            padding: 15px 20px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .sidebar-menu li:hover {
            background: #34495e;
        }
        .sidebar-menu li i {
            margin-right: 10px;
        }
        .sidebar-menu li span {
            display: inline-block;
        }
        .sidebar.collapsed .sidebar-menu li span {
            display: none;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: margin-left 0.3s;
        }
        .main-content.expanded {
            margin-left: 60px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        .header button {
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
        .stats div {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            width: 30%;
            transition: transform 0.3s;
        }
        .stats div:hover {
            transform: translateY(-5px);
        }
        .stats div h3 {
            margin: 0 0 10px;
            font-size: 18px;
            color: #333;
        }
        .stats div p {
            font-size: 24px;
            color: #0275d8;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1f1f1;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn.confirmer {
            background-color: #5cb85c;
        }
        .btn.confirmer:hover {
            background-color: #4cae4c;
        }
        .btn.rejeter {
            background-color: #d9534f;
        }
        .btn.rejeter:hover {
            background-color: #c9302c;
        }
        .btn-menu {
        
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            .sidebar.collapsed {
                width: 0;
            }
            .main-content {
                margin-left: 60px;
            }
            .main-content.expanded {
                margin-left: 0;
            }
            .btn-menu {
                display: block;
            }
            .sidebar-header h3, .sidebar-menu li span {
                display: none;
            }

            /* Style de base pour le menu latéral */
.sidebar-menu {
    list-style-type: none;
    padding: 0;
    margin: 0;
    width: 250px;
    background-color: #2c3e50;
    height: 100vh;
    font-family: 'Arial', sans-serif;
}

.sidebar-menu li {
    padding: 15px;
    border-bottom: 1px solid #34495e;
    transition: background-color 0.3s ease;
}

.sidebar-menu li:hover {
    background-color: #34495e;
}

.sidebar-menu li a {
    text-decoration: none;
    color: #ecf0f1;
    display: flex;
    align-items: center;
}

.sidebar-menu li span {
    margin-left: 10px;
}

.sidebar-menu li i {
    font-size: 18px;
    color: #ecf0f1;
}

/* Style pour l'icône de déconnexion */
.sidebar-menu li:last-child {
    border-bottom: none;
    margin-top: auto;
    background-color: #e74c3c;
}

.sidebar-menu li:last-child:hover {
    background-color: #c0392b;
}

/* Style pour le lien actif */
.sidebar-menu li.active {
    background-color: #34495e;
}

/* Style pour le texte */
.sidebar-menu li span {
    font-size: 16px;
    color: #ecf0f1;
}
/* Style de base pour les liens */
.sidebar-menu li a {
    text-decoration: none;
    color: #ecf0f1;
    display: flex;
    align-items: center;
    padding: 10px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

/* Effet au survol des liens */
.sidebar-menu li a:hover {
    background-color: #34495e;
    color: #ffffff;
    transform: translateX(5px); /* Décalage léger vers la droite */
}

/* Style pour les liens actifs (si vous avez une classe active) */
.sidebar-menu li a.active {
    background-color: #3498db;
    color: #ffffff;
    font-weight: bold;
}

/* Style pour les icônes dans les liens */
.sidebar-menu li a i {
    margin-right: 10px;
    font-size: 18px;
    transition: color 0.3s ease;
}

/* Effet au survol des icônes */
.sidebar-menu li a:hover i {
    color: #3498db; /* Changement de couleur de l'icône au survol */
}
        }

        .sidebar-menu li span {
    font-size: 16px;
    color: #ecf0f1;
}
/* Style de base pour les liens */
.sidebar-menu li a {
    text-decoration: none;
    color: #ecf0f1;
    display: flex;
    align-items: center;
    padding: 10px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

/* Effet au survol des liens */
.sidebar-menu li a:hover {
    background-color: #34495e;
    color: #ffffff;
    transform: translateX(5px); /* Décalage léger vers la droite */
}

/* Style pour les liens actifs (si vous avez une classe active) */
.sidebar-menu li a.active {
    background-color: #3498db;
    color: #ffffff;
    font-weight: bold;
}

/* Style pour les icônes dans les liens */
.sidebar-menu li a i {
    margin-right: 10px;
    font-size: 18px;
    transition: color 0.3s ease;
}

/* Effet au survol des icônes */
.sidebar-menu li a:hover i {
    color: #3498db; /* Changement de couleur de l'icône au survol */
}
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="<?php echo htmlspecialchars($_SESSION['img'], ENT_QUOTES, 'UTF-8');  ?>" alt="Profile Photo">
            <h3>Admin</h3>
        </div>
        <ul class="sidebar-menu">
          
            <li><i class="fas fa-users"></i><span><a href="liste.php">Utilisateur</a></span></li>
            <li><i class="fas fa-calendar-alt"></i><span><a href="adminconge.php">Gestion congees</a></span></li>
            <li><i class="fas fa-sign-out-alt"></i><span><a href="logout.php">deconnexion</a></span></li>
        </ul>
    </div>
    <div class="main-content" id="mainContent">
        <div class="header">
            <h1>Gestion des Congés</h1>
            <button class="btn-menu" id="btnMenu"><i class="fas fa-bars"></i></button>
        </div>
        <div class="stats">
            <div>
                <h3>Demandes en attente</h3>
                <p><?php echo $stats['total_attente']; ?></p>
            </div>
            <div>
                <h3>Demandes confirmées</h3>
                <p><?php echo $stats['total_confirme']; ?></p>
            </div>
            <div>
                <h3>Demandes rejetées</h3>
                <p><?php echo $stats['total_rejete']; ?></p>
            </div>
        </div>
        <table id="congesTable" class="display">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($conges as $conge): ?>
                <tr>
                    <td><?php echo htmlspecialchars($conge['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['rolee'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['date_debut'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['date_fin'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['motif'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($conge['statut'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <?php if ($conge['statut'] === 'En attente'): ?>
                        <a href="confirmer.php?id=<?php echo $conge['id']; ?>" class="btn confirmer">Confirmer</a>
                        <a href="rejeter.php?id=<?php echo $conge['id']; ?>" class="btn rejeter">Rejeter</a>
                        <?php else: ?>
                        <span>-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#congesTable').DataTable();

            $('#btnMenu').click(function() {
                $('#sidebar').toggleClass('collapsed');
                $('#mainContent').toggleClass('expanded');
            });
        });
    </script>
</body>
</html>