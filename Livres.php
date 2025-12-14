<?php
require_once 'config/Database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/LivreController.php';

// Vérification de l'authentification
$auth = new AuthController();
$auth->checkAuth();

// Initialisation de la base de données
$database = new Database();
$db = $database->getConnection();

// Gestion des requêtes
$livreController = new LivreController($db);
$livreController->handleRequest();
?>