<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Employé</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #f7c8ff, #ffcb92, #fdff92, #c8ffc4, #92d3ff, #d3c8ff);
            background-size: 200% 200%;
            animation: gradient 10s ease infinite;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        header {
            background-color: #2c3e50;
            padding: 10px 20px;
            color: white;
        }

        header h1 {
            margin: 0;
            animation-name: aa;
            animation-duration: 4s;
            animation-iteration-count: infinite;
        }
        @keyframes aa {
            0%{color: red;}
            50%{color: orange;}
            80%{color: yellow;}
            100%{color:red ;}
        }

        nav {
            display: flex;
            justify-content: space-around;
            background-color: #34495e;
            padding: 10px 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #1abc9c;
        }

        .content {
            flex: 1; /* Permet à la section principale de s'étendre */
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #2c3e50;
        }

        .content h2 {
            font-size: 32px;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px 20px;
        }

        footer p {
            margin: 5px 0;
        }

        footer a {
            color: #1abc9c;
            text-decoration: none;
            font-weight: bold;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
    
</head>
<body>
    <?php
    require_once('connect.php');
    $connexion = connect();
    session_start();
    if (!isset($_SESSION['id'])       ) {
        header("Location: login.html");
        exit();
    }
    
    ?>
    <header>
        <h1>Bienvenue sur la page d'accueil</h1>
    </header>
    <nav>
        <a href="liste.php">Liste d'employés</a>
        <a href="adminconge.php">conge d'employés</a>
        <a href="logout.php">Se déconnecter</a>
    </nav>
    <div class="content">
      
    </div>
    <footer  id="Contactez-nous">
        
            <h2>Contactez-nous</h2>
            <p>Si vous avez des questions, veuillez nous envoyer un e-mail à <a href="mailto:support@axiasolution.com">support@axiasolution.com</a>.</p>
        
        <p>&copy; 2025 Axia congees. Tous droits réservés.</p>
        <p>Visite non site <a href="https://www.axiasolution.com/">Axia</a>.</p>
    </footer>
</body>
</html>
