// header.js - Script pour gérer le menu burger en version mobile
// Ce fichier contient les fonctionnalités JavaScript pour la navigation responsive

// Attend que le DOM soit complètement chargé avant d'exécuter le code
document.addEventListener('DOMContentLoaded', function() {
    // Récupération des éléments du DOM
    const menuBurger = document.getElementById('menu-burger'); // Bouton menu burger
    const navPrincipale = document.getElementById('nav-principale'); // Navigation principale
    
    // Gestion du clic sur le menu burger
    menuBurger.addEventListener('click', function() {
        // Basculer la classe active pour afficher/masquer le menu
        navPrincipale.classList.toggle('active');
        menuBurger.classList.toggle('active');
        // toggle() ajoute la classe si elle est absente, la retire si elle est présente
    });
    
    // Fermer le menu mobile lorsqu'un lien est cliqué
    const liensNav = document.querySelectorAll('.liste-nav a');
    // querySelectorAll() retourne une NodeList de tous les liens de navigation
    
    liensNav.forEach(lien => {
        lien.addEventListener('click', function() {
            // Retirer les classes active pour fermer le menu
            navPrincipale.classList.remove('active');
            menuBurger.classList.remove('active');
        });
    });
});