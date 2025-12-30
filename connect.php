<?php
function connect()
{
    $config = require 'config.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['db']};charset=UTF8";

    try {
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
        $pdo = new PDO($dsn, $config['user'], $config['password'], $options);
        return $pdo;
    } catch (PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage();
        return null;
    }
}
?>
