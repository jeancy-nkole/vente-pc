<?php
// logout.php - Page de déconnexion pour l'administration RomPaK-PC
// Ce fichier gère la déconnexion sécurisée de l'administrateur

session_start(); // Démarrage de la session pour accéder aux variables de session
// session_start() doit être la première instruction du fichier

// Destruction de toutes les données de session
// Cette fonction supprime :
// - Toutes les variables de session ($_SESSION)
// - Le fichier de session sur le serveur
// - Le cookie de session du navigateur
session_destroy();
// session_destroy() efface complètement la session en cours

// Redirection immédiate vers la page de connexion
// Après la déconnexion, l'utilisateur doit se reconnecter pour accéder à l'admin
header("Location: login.php");
// header() envoie un en-tête HTTP de redirection

// Arrêt du script pour s'assurer qu'aucun code n'est exécuté après la redirection
exit;
// exit termine l'exécution du script immédiatement
?>