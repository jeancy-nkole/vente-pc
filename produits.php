<?php
// produits.php - Page des produits avec 20 ordinateurs RomPaK-PC
// Ce fichier affiche tous les produits disponibles avec système de filtrage

session_start(); // Démarrage de la session pour gérer les variables de session
?>
<?php include 'header.php'; // Inclusion de l'en-tête du site ?>

<!-- Lien vers la feuille de style spécifique aux produits -->
<link rel="stylesheet" href="produits.css">

<main>
    <section class="section-produits">
        <div class="conteneur">
            <!-- En-tête de la section produits -->
            <h1 class="titre-principal">Nos Ordinateurs</h1>
            <p class="sous-titre">Decouvrez notre selection d'ordinateurs de grandes marques</p>
            
            <!-- Filtres par marque -->
            <div class="filtres-marques">
                <!-- Bouton pour afficher tous les produits -->
                <button class="bouton-filtre active" data-marque="tous">Toutes les marques</button>
                <!-- Boutons de filtre pour chaque marque -->
                <button class="bouton-filtre" data-marque="hp">HP</button>
                <button class="bouton-filtre" data-marque="lenovo">Lenovo</button>
                <button class="bouton-filtre" data-marque="dell">Dell</button>
                <button class="bouton-filtre" data-marque="msi">MSI</button>
                <button class="bouton-filtre" data-marque="acer">Acer</button>
                <button class="bouton-filtre" data-marque="toshiba">Toshiba</button>
                <button class="bouton-filtre" data-marque="apple">Apple</button>
            </div>
            
            <!-- Grille des produits générée par JavaScript -->
            <div class="grille-produits" id="grille-produits">
                <!-- Les produits seront generes dynamiquement par JavaScript -->
                <!-- Cette approche permet de séparer les données (JavaScript) de la présentation (HTML) -->
            </div>
        </div>
    </section>
</main>

<!-- Inclusion du fichier JavaScript contenant les données des produits -->
<script src="TablesDesProduits.js"></script>

<script>
    // Fonction pour afficher les produits dans la grille
    // Prend en paramètre la marque à filtrer (par défaut 'tous')
    function afficherProduits(marque = 'tous') {
        const grilleProduits = document.getElementById('grille-produits');
        grilleProduits.innerHTML = ''; // Vidage de la grille avant nouveau remplissage
        
        // Filtrage des produits selon la marque sélectionnée
        const produitsFiltres = marque === 'tous' 
            ? produits // Tous les produits si pas de filtre
            : produits.filter(prod => prod.marque === marque); // Filtrage par marque
        
        // Création du HTML pour chaque produit filtré
        produitsFiltres.forEach(produit => {
            const produitHTML = `
                <div class="carte-produit" data-marque="${produit.marque}">
                    <div class="image-produit">
                        <!-- Image du produit avec fallback si image manquante -->
                        <img src="${produit.image}" alt="${produit.nom}" class="image-produit-reel" onerror="this.src='images/placeholder-computer.jpeg'">
                        <!-- Overlay avec badge de marque -->
                        <div class="overlay-image">
                            <!-- Badge de marque avec couleur spécifique -->
                            <div class="marque-produit ${produit.marque}">${produit.marque.toUpperCase()}</div>
                        </div>
                    </div>
                    <div class="details-produit">
                        <h3 class="nom-produit">${produit.nom}</h3>
                        <p class="description-produit">${produit.description}</p>
                        <div class="caracteristiques">
                            ${produit.caracteristiques.map(carac => `<span class="carac-item">${carac}</span>`).join('')}
                        </div>
                        <div class="prix-produit">${produit.prix} $</div>
                        <!-- Lien vers la page de commande avec pré-remplissage du produit -->
                        <a href="commande.php?produit=${encodeURIComponent(produit.nom)}" class="bouton bouton-primaire">Commander</a>
                    </div>
                </div>
            `;
            grilleProduits.innerHTML += produitHTML; // Ajout du produit à la grille
        });
    }

    // Fonction pour initialiser les filtres par marque
    function initialiserFiltres() {
        const boutonsFiltre = document.querySelectorAll('.bouton-filtre');
        
        // Ajout d'un écouteur d'événement à chaque bouton de filtre
        boutonsFiltre.forEach(bouton => {
            bouton.addEventListener('click', function() {
                // Retrait de la classe active de tous les boutons
                boutonsFiltre.forEach(btn => btn.classList.remove('active'));
                // Ajout de la classe active au bouton cliqué
                this.classList.add('active');
                // Récupération de la marque à filtrer depuis l'attribut data
                const marque = this.getAttribute('data-marque');
                // Affichage des produits filtrés
                afficherProduits(marque);
            });
        });
    }

    // Initialisation de la page au chargement du DOM
    document.addEventListener('DOMContentLoaded', function() {
        afficherProduits(); // Affichage initial de tous les produits
        initialiserFiltres(); // Initialisation des filtres
    });
</script>

<?php include 'footer.php'; // Inclusion du pied de page ?>