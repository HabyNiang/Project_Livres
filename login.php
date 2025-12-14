<?php
require_once 'controllers/AuthController.php';

$auth = new AuthController();

// Si déjà connecté, rediriger vers l'accueil
if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($auth->login($username, $password)) {
        header("Location: index.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
}

// Afficher le formulaire de connexion
include 'views/login_form.php';
?>